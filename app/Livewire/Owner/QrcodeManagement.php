<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TableQrCode;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QrcodeManagement extends Component
{
    public string $prefix = 'Table';
    public int $quantity = 1;
    public string $status = 'active';

    protected function rules()
    {
        return [
            'prefix'   => 'required|string|max:50',
            'quantity' => 'required|integer|min:1|max:500',
            'status'   => 'required|in:active,inactive',
        ];
    }

    public function createTableQr()
    {
        $this->validate();

        $barId = auth()->user()->bar_id; // adjust if needed

        for ($i = 1; $i <= $this->quantity; $i++) {

            $label = "{$this->prefix} {$i}";
            $token = Str::uuid();

            $link = route('table.order', [
                'bar' => $barId,
                'table' => $token,
            ]);

            $qrPath = "qrcodes/tables/{$barId}/{$token}.png";

            QrCode::format('png')
                ->size(300)
                ->generate($link, storage_path("app/public/{$qrPath}"));

            TableQrCode::create([
                'bar_id'          => $barId,
                'label'           => $label,
                'status'          => $this->status,
                'qr_image_path'   => $qrPath,
                'qr_link'         => $link,
                'today_scans'     => 0,
                'total_scans'     => 0,
                'last_scanned_at' => null,
            ]);
        }

        $this->reset(['prefix', 'quantity', 'status']);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Table QR codes generated successfully',
        ]);
    }

    public function render()
    {
        return view('livewire.owner.qrcode-management')->layout('components.layouts.ownerapp', [
            'title' => 'Table Qr Code Management'
        ]);
    }
}
