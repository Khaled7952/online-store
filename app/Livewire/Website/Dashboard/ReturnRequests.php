<?php

namespace App\Livewire\Website\Dashboard;

use App\Models\Admin;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Order;
use App\Models\Contact;
use App\Notifications\CreateReturnRequestNotification;
use App\Utils\ImageManger;

class ReturnRequests extends Component
{
    use WithFileUploads;

    public $screen = 'dashboard';
    public $auth_user;

    public $name;
    public $email;
    public $phone;

    public $selectedOrder;
    public $orderItems = [];
    public $quantities = [];
    public $selectedProducts = [];

    public $attachment;
    public $message;
    public $return_address;

    public $orders;

    protected ImageManger $imageManager;

    public function boot(ImageManger $imageManager)
    {
        $this->imageManager = $imageManager;
    }

    public function mount($auth_user)
    {
        $this->screen = request()->get('tab', 'dashboard');

        $this->auth_user = $auth_user->load('contacts');

        $this->name = $auth_user->name;
        $this->email = $auth_user->email;
        $this->phone = $auth_user->phone;

        $this->orders = Order::with('orderItems.product')->where('user_id', $auth_user->id)->get();
    }

    #[On('returnsSelectScreen')]
    public function selectScreen($screen)
    {
        $this->screen = $screen;
    }

    public function updatedSelectedOrder($value)
    {
        $order = Order::with('orderItems.product')->where('order_id', trim($value))->first();

        if (!$order) {
            $this->orderItems = [];
            $this->quantities = [];
            $this->selectedProducts = [];
            return;
        }

        $this->orderItems = $order->orderItems;

        $this->quantities = [];
        foreach ($order->orderItems as $item) {
            $this->quantities[$item->id] = 0;
        }

        $this->selectedProducts = [];
    }

    private function generateComplaintNumber()
    {
        do {
            $number = 'R-' . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (Contact::where('complaint_number', $number)->exists());

        return $number;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'selectedOrder' => 'required',
            'attachment' => 'required|image|mimes:jpg,jpeg,png|max:5000',
            'selectedProducts' => 'required|array|min:1',
            'return_address' => 'required|string|max:500',
        ]);

        $products = [];

        foreach ($this->orderItems as $item) {
            if (!in_array($item->id, $this->selectedProducts)) {
                continue;
            }

            $qty = $this->quantities[$item->id] ?? 0;

            if ($qty > 0) {
                $products[] = [
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'ordered_qty' => $item->quantity,
                    'return_qty' => $qty,
                    'attributes' => $item->attributes ?? null,
                ];
            }
        }

        $file = $this->imageManager->uploadSingleImage('/', $this->attachment, 'users');

        $complaintNumber = $this->generateComplaintNumber();

        $contact = Contact::create([
            'user_id' => $this->auth_user->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'order_number' => $this->selectedOrder,
            'products' => $products,
            'attachment' => $file,
            'message' => $this->message,
            'is_read' => false,
            'replay_status' => false,
            'complaint_number' => $complaintNumber,
            'return_address' => $this->return_address,
        ]);

        $roles = ['superadmin', 'admin', 'seller'];

        $admins = Admin::whereHas('roles', function ($query) use ($roles) {
            $query->whereIn('name', $roles);
        })->get();

        foreach ($admins as $admin) {
            $admin->notify(new CreateReturnRequestNotification($contact));
        }

        $this->dispatch('returnRequestSent', __('profile.return_request_sent'));

        $this->reset(['selectedOrder', 'orderItems', 'quantities', 'selectedProducts', 'attachment', 'message', 'return_address']);
    }

    public function render()
    {
        return view('livewire.website.dashboard.return-requests');
    }
}
