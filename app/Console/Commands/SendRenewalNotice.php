<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Mail\RenewalNotice;
use App\Models\Backend\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Backend\ProductDelivery;

class SendRenewalNotice extends Command
{
    protected $signature   = 'renewal:notify';
    protected $description = 'Send renewal notice emails to customers one day before expiration.';

    public function handle()
    {

        $products = Product::where('renew_notice', 1)->pluck('id')->toArray();
        // Get all product deliveries expiring tomorrow
        $tomorrow = Carbon::tomorrow();

        $expiringDeliveries = ProductDelivery::whereDate('end_date', $tomorrow)
                                            ->whereHas('orderProduct', function ($query) use ($products) {
                                                $query->whereIn('product_id', $products); // Check if renewal notice is enabled
                                            })
                                            ->get();


        foreach ($expiringDeliveries as $delivery) {


            if($delivery->orderProduct && @$delivery->orderProduct->order && @$delivery->orderProduct->order->customer) {
                // $this->sendRenewalEmail($delivery);
                $this->info("Renewal email sent to: " . $delivery->orderProduct->order->customer->email);
                $this->info("order id: " . $delivery->orderProduct->order->order_code);
            }

        }

        $this->info("Renewal emails sent successfully.");
    }

    private function sendRenewalEmail($delivery)
    {
        Mail::to($delivery->orderProduct->order->customer->email)->queue(new RenewalNotice($delivery));
    }
}
