<?php

namespace App\Livewire\Owner;

use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;


class StaffManagement extends Component
{
    public $name;
    public $email;
    public $phone_number;
    public $role;
    public $assigned_table;
    public $status = 'active';

    public $totalStaff;
    public $activeStaff;
    public $inactiveStaff;
    public $staffList;

    public function mount()
    {
        $this->loadSummary();
    }

    public function loadSummary()
    {
        $barId = Auth::user()->bar->id;

        $this->totalStaff = Staff::where('bar_id', $barId)->count();
        $this->activeStaff = Staff::where('bar_id', $barId)->where('status', 'active')->count();
        $this->inactiveStaff = Staff::where('bar_id', $barId)->where('status', 'inactive')->count();

        $this->staffList = Staff::where('bar_id', $barId)->latest()->get();
    }

    public function addStaff()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'nullable|string',
            'role' => 'required|string',
        ]);

        $barId = Auth::user()->bar->id;

        $barSubdomain = Auth::user()->bar->subdomain ?? 'default';
        $link = "http://{$barSubdomain}/staff/" . uniqid();

        // ✅ Generate QR code using chillerlan/php-qrcode
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_H,
            'scale' => 5,
            'imageBase64' => false,
        ]);

        $qrCode = (new QRCode($options))->render($link);

        $qrPath = null;

        if ($qrCode) {
            $fileName = uniqid('staff_') . '.png';
            $path = 'qr-codes/' . $fileName; // store inside storage/app/public/qr-codes
            Storage::disk('public')->put($path, $qrCode);
            $qrPath = 'storage/' . $path; // public path for browser access
        }

        // Save staff data
        Staff::create([
            'bar_id' => $barId,
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'role' => $this->role,
            'assigned_table' => $this->assigned_table,
            'link' => $link,
            'qr_code' => $qrPath,
            'status' => 'active',
        ]);

        $this->reset(['name', 'email', 'phone_number', 'role', 'assigned_table']);
        $this->loadSummary();

        session()->flash('success', 'Staff added successfully with QR code.');
    }

    public function toggleStatus($id)
    {
        $staff = Staff::find($id);
        if ($staff) {
            $staff->status = $staff->status === 'active' ? 'inactive' : 'active';
            $staff->save();
            $this->loadSummary();
        }
    }

    public function render()
    {
        return view('livewire.owner.staff-management')
            ->layout('components.layouts.ownerapp', [
                'title' => 'Staff Management'
            ]);
    }
}
