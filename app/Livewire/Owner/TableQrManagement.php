<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\TableQrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Livewire\WithPagination;
use Livewire\Attributes\On; 

class TableQrManagement extends Component
{
    use WithPagination;

    public $prefix = 'Table'; 
    public $quantity = 1;
    public $status = 'active';
    
    public $totalQrCode;
    public $activeQrCode;
    public $inactiveQrCode;

    public $perPage = 10;
    
    public array $selectedTableQrcode = [];
    public bool $selectAll = false;
    
    public function mount()
    {
        abort_unless(Auth::check() && Auth::user()->bar, 403);

        $this->loadSummary();
    }

    public function loadSummary()
    {
        $barId = Auth::user()->bar->id;

        $this->totalQrCode = TableQrCode::where('bar_id', $barId)->count();
        $this->activeQrCode= TableQrCode::where('bar_id', $barId)->where('status', 'active')->count();
        $this->inactiveQrCode = TableQrCode::where('bar_id', $barId)->where('status', 'disabled')->count();
    }

    protected $rules = [
        'prefix'   => 'required|string|max:50',
        'quantity' => 'required|integer|min:1|max:200',
        'status'   => 'required|in:active,disabled',
    ];

    public function createTableQr()
    {
        $this->validate();

        $bar = Auth::user()->bar;
        $safeBarFolder = 'bar_' . $bar->id;

        // ✅ Get the current max number for this prefix
        $lastTable = TableQrCode::where('bar_id', $bar->id)
            ->where('label', 'like', "{$this->prefix} %")
            ->orderBy('id', 'desc')
            ->first();

        $start = 1;
        if ($lastTable) {
            preg_match('/\d+$/', $lastTable->label, $matches);
            $start = isset($matches[0]) ? ((int)$matches[0] + 1) : 1;
        }

        for ($i = $start; $i < $start + $this->quantity; $i++) {

            $tableQr = TableQrCode::create([
                'bar_id' => $bar->id,
                'label'  => "{$this->prefix} {$i}",
                'status' => $this->status,
            ]);

            $link = $tableQr->generateQrLink();

            $options = new QROptions([
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_H,
                'scale'      => 5, 
                'imageBase64'=> false,
            ]);

            $qrImage = (new QRCode($options))->render($link);

            $fileName = uniqid('table_') . '.png';
            $path = "qr-codes/{$safeBarFolder}/{$fileName}";
            Storage::disk('public')->put($path, $qrImage);

            $tableQr->update([
                'qr_image_path' => "storage/{$path}",
                'qr_link'       => $link,
            ]);
        }

        $this->reset(['prefix', 'quantity', 'status']);

        $this->dispatch('table-qr-created', [
            'message' => 'Table QR codes generated successfully'
        ]);

        $this->loadSummary();
    }

    public function toggleStatus($id)
    {
        $tableqrcode = TableQrCode::where('id', $id)
            ->where('bar_id', auth()->user()->bar->id)
            ->firstOrFail();

        if ($tableqrcode) {
            $tableqrcode->status = $tableqrcode->status === 'active' ? 'disabled' : 'active';
            $tableqrcode->save();
            $this->loadSummary();

            $statusMessage = $tableqrcode->status === 'active'
                ? 'Qr-Code activated successfully!'
                : 'Qr-Code deactivated successfully!';

            $this->dispatch('status-changed', message: $statusMessage, status: $tableqrcode->status);
        }
    }

    #[On('delete-tableQr-confirmed')]
    public function deleteProductConfirmed($tableqrId)
    {
        $bar = auth()->user()->bar;
        $tableQr = TableQrCode::where('id', $tableqrId)
                          ->where('bar_id', $bar->id)
                          ->first();

        if (!$tableQr) {
            $this->dispatch('notify', type: 'error', message: 'Qr-code not found.');
            return;
        }

        if ($tableQr->qr_image_path && Storage::disk('public')->exists(str_replace('storage/', '', $tableQr->qr_image_path))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $tableQr->qr_image_path));
        }

        $tableQr->delete();
        
        session()->flash('deleted', 'Table Qr-code deleted successfully!');

        // Use Livewire redirect
        $this->redirect(request()->header('referer') ?? route('owner.table_qrcode'));
        
    }

    public function updatedSelectAll($value)
    {
        $barId = auth()->user()->bar->id;

        if ($value) {
            $this->selectedTableQrcode = TableQrCode::where('bar_id', $barId)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedTableQrcode = [];
        }
    }



    public function deleteSelected()
    {
        if (empty($this->selectedTableQrcode)) {
            return;
        }

        $barId = auth()->user()->bar->id;

        $tableqrcodes = TableQrCode::whereIn('id', $this->selectedTableQrcode)
            ->where('bar_id', $barId)
            ->get();

        foreach ($tableqrcodes as $tableqrcode) {
            if ($tableqrcode->qr_image_path && Storage::disk('public')->exists(str_replace('storage/', '', $tableqrcode->qr_image_path))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $tableqrcode->qr_image_path));
            }
        }

        TableQrCode::whereIn('id', $this->selectedTableQrcode)
            ->where('bar_id', $barId)
            ->delete();

        $this->reset(['selectedTableQrcode', 'selectAll']);

        session()->flash('deleted', 'Selected table Qr-Code deleted.'); 

        $this->redirect(request()->header('referer') ?? route('dashboard.table_qrcode'));
    }

    public function render()
    {
        $barId = Auth::user()->bar->id;

        $QrCodeList = TableQrCode::where('bar_id', $barId)
            ->orderBy('id', 'asc')
            ->paginate((int) $this->perPage);

        return view('livewire.owner.table-qr-management', ['QrCodeList' => $QrCodeList,])->layout('components.layouts.ownerapp', [
                'title' => 'Table QR Codes'
            ]);
    }
}
