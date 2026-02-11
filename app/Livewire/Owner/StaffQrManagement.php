<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Livewire\WithPagination;
use Livewire\Attributes\On; 

class StaffQrManagement extends Component
{
    use WithPagination;
    
    public $totalQrCode;
    public $activeQrCode;
    public $inactiveQrCode;
    
    public $perPage = 10;
    
    public array $selectedStaffQrcode = [];
    public bool $selectAll = false;

    public function mount()
    {
        abort_unless(Auth::check() && Auth::user()->bar, 403);

        $this->loadSummary();
    }

    public function loadSummary()
    {
        $barId = Auth::user()->bar->id;

        $this->totalQrCode = Staff::where('bar_id', $barId)->count();
        $this->activeQrCode= Staff::where('bar_id', $barId)->where('status', 'active')->count();
        $this->inactiveQrCode = Staff::where('bar_id', $barId)->where('status', 'disabled')->count();
    }
    public function toggleStatus($id)
    {
        $staffqrcode = Staff::where('id', $id)
            ->where('bar_id', auth()->user()->bar->id)
            ->firstOrFail();

        if ($staffqrcode) {
            $staffqrcode->status = $staffqrcode->status === 'active' ? 'inactive' : 'active';
            $staffqrcode->save();
            $this->loadSummary();

            $statusMessage = $staffqrcode->status === 'active'
                ? 'Qr-Code activated successfully!'
                : 'Qr-Code deactivated successfully!';

            $this->dispatch('status-changed', message: $statusMessage, status: $staffqrcode->status);
        }
    }

    #[On('delete-staffQr-confirmed')]
    public function deleteProductConfirmed($staffqrId)
    {
        $bar = auth()->user()->bar;
        $staffQr = Staff::where('id', $staffqrId)
                          ->where('bar_id', $bar->id)
                          ->first();

        if (!$staffQr) {
            $this->dispatch('notify', type: 'error', message: 'Qr-code not found.');
            return;
        }

        if ($staffQr->qr_image_path && Storage::disk('public')->exists(str_replace('storage/', '', $staffQr->qr_image_path))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $staffQr->qr_image_path));
        }

        $staffQr->delete();
        
        session()->flash('deleted', 'Table Qr-code deleted successfully!');

        // Use Livewire redirect
        $this->redirect(request()->header('referer') ?? route('owner.staff_qrcode'));
        
    }

    public function updatedSelectAll($value)
    {
        $barId = auth()->user()->bar->id;

        if ($value) {
            $this->selectedStaffQrcode = Staff::where('bar_id', $barId)
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedStaffQrcode = [];
        }
    }



    public function deleteSelected()
    {
        if (empty($this->selectedStaffQrcode)) {
            return;
        }

        $barId = auth()->user()->bar->id;

        $staffqrcodes = Staff::whereIn('id', $this->selectedStaffQrcode)
            ->where('bar_id', $barId)
            ->get();

        foreach ($staffqrcodes as $staffqrcode) {
            if ($staffqrcode->qr_code && Storage::disk('public')->exists(str_replace('storage/', '', $staffqrcode->qr_code))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $staffqrcode->qr_code));
            }
        }

        Staff::whereIn('id', $this->selectedStaffQrcode)
            ->where('bar_id', $barId)
            ->delete();

        $this->reset(['selectedStaffQrcode', 'selectAll']);

        session()->flash('deleted', 'Selected staff Qr-Code deleted.'); 

        $this->redirect(request()->header('referer') ?? route('dashboard.staff_qrcode'));
    }

    public function render()
    {
        $barId = Auth::user()->bar->id;

        $QrCodeList = Staff::where('bar_id', $barId)
            ->orderBy('id', 'asc')
            ->paginate((int) $this->perPage);

        return view('livewire.owner.staff-qr-management', ['QrCodeList' => $QrCodeList,])->layout('components.layouts.ownerapp', [
                'title' => 'Staff QR Codes'
            ]);
    }
}
