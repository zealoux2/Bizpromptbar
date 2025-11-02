<?php

namespace App\Livewire\Owner;

use App\Models\Staff;
use App\Models\StaffCategory;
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
    public $staffcategories = [];

    public function mount()
    {
        $bar = Auth::user()->bar;
        $this->staffcategories = $bar ? $bar->staffcategories()->pluck('name')->toArray() : [];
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

        $bar = Auth::user()->bar;
        $barId = $bar->id;

        $staff = Staff::create([
            'bar_id' => $barId,
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'role' => $this->role,
            'assigned_table' => $this->assigned_table,
            'status' => 'active',
        ]);

        $link = $staff->staff_link; // uses getStaffLinkAttribute()

        // ✅ Generate QR code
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
            $path = 'qr-codes/' . $fileName;
            Storage::disk('public')->put($path, $qrCode);
            $qrPath = 'storage/' . $path;
        }

        // ✅ Update link and qr_code
        $staff->update([
            'link' => $link,
            'qr_code' => $qrPath,
        ]);

        StaffCategory::firstOrCreate([
            'bar_id' => $barId,
            'name' => $this->role,
        ]);

        $this->reset(['name', 'email', 'phone_number', 'role', 'assigned_table']);
        $this->loadSummary();

        $this->dispatch('staff-added', [
            'message' => 'Staff added successfully with QR code.'
        ]);
    }


    public function toggleStatus($id)
    {
        $staff = Staff::find($id);
        if ($staff) {
            $staff->status = $staff->status === 'active' ? 'inactive' : 'active';
            $staff->save();
            $this->loadSummary();

            // ✅ Dispatch SweetAlert
            $statusMessage = $staff->status === 'active'
                ? 'Staff activated successfully!'
                : 'Staff deactivated successfully!';

            $this->dispatch('status-changed', message: $statusMessage, status: $staff->status);
        }
    }

    public function render()
    {
        return view('livewire.owner.staff-management', [
            'staffcategories' => $this->staffcategories,])
            ->layout('components.layouts.ownerapp', [
                'title' => 'Staff Management'
            ]);
    }
}
