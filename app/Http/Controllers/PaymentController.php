<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function initiate($orderId)
    {
        $order = Order::where('id', $orderId)->where('user_id', Auth::id())->firstOrFail();
        
        if ($order->payment_status) {
            return redirect()->route('orders.show', $order->id)->with('info', 'Payment already completed.');
        }

        // SSLCommerz Integration
        $sslcommerz = new SSLCommerz();
        
        $post_data = array();
        $post_data['store_id'] = config('services.sslcommerz.store_id');
        $post_data['store_passwd'] = config('services.sslcommerz.store_password');
        $post_data['total_amount'] = $order->grand_total;
        $post_data['currency'] = "BDT";
        $post_data['tran_id'] = "TXN-" . strtoupper(Str::random(10));
        $post_data['success_url'] = route('payment.success');
        $post_data['fail_url'] = route('payment.fail');
        $post_data['cancel_url'] = route('payment.cancel');
        
        $post_data['cus_name'] = $order->shipping_fullname;
        $post_data['cus_email'] = $order->shipping_email;
        $post_data['cus_add1'] = $order->shipping_address;
        $post_data['cus_city'] = $order->shipping_city;
        $post_data['cus_postcode'] = $order->shipping_postal_code;
        $post_data['cus_country'] = "Bangladesh";
        $post_data['cus_phone'] = $order->shipping_phone;
        
        $post_data['shipping_method'] = "NO";
        $post_data['product_name'] = "Organic Products";
        $post_data['product_category'] = "Organic";
        $post_data['product_profile'] = "general";
        
        $post_data['value_a'] = $order->id; // Order ID
        $post_data['value_b'] = Auth::id(); // User ID
        
        // Create payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => $post_data['tran_id'],
            'amount' => $order->grand_total,
            'status' => 'pending',
        ]);
        
        // Initialize SSLCommerz
        if (config('services.sslcommerz.environment') == 'sandbox') {
            $sslcommerz->setSandboxMode(true);
        } else {
            $sslcommerz->setSandboxMode(false);
        }
        
        $sslcommerz->setPostData($post_data);
        $payment_url = $sslcommerz->getPaymentUrl();
        
        return redirect($payment_url);
    }

    public function success(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $order_id = $request->input('value_a');
        
        $payment = Payment::where('transaction_id', $tran_id)->firstOrFail();
        $order = Order::findOrFail($order_id);
        
        // Verify payment with SSLCommerz
        $sslcommerz = new SSLCommerz();
        $validation = $sslcommerz->validatePayment($tran_id);
        
        if ($validation) {
            $payment->update([
                'status' => 'success',
                'bank_transaction_id' => $request->input('bank_tran_id'),
                'response_data' => $request->all(),
            ]);
            
            $order->update([
                'payment_status' => true,
                'status' => 'processing',
            ]);
            
            return redirect()->route('orders.show', $order->id)->with('success', 'Payment completed successfully.');
        } else {
            return redirect()->route('payment.fail');
        }
    }

    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');
        
        if ($tran_id) {
            $payment = Payment::where('transaction_id', $tran_id)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'response_data' => $request->all(),
                ]);
            }
        }
        
        return view('payment.fail')->with('error', 'Payment failed. Please try again.');
    }

    public function cancel(Request $request)
    {
        $tran_id = $request->input('tran_id');
        
        if ($tran_id) {
            $payment = Payment::where('transaction_id', $tran_id)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'response_data' => $request->all(),
                ]);
            }
        }
        
        return view('payment.cancel')->with('info', 'Payment cancelled.');
    }
}

// SSLCommerz Helper Class
class SSLCommerz
{
    private $sandbox = true;
    private $api_url = "https://securepay.sslcommerz.com/gwprocess/v4/api.php";
    private $validation_url = "https://securepay.sslcommerz.com/validator/api/validationserverAPI.php";
    private $sandbox_api_url = "https://sandbox.sslcommerz.com/gwprocess/v4/api.php";
    private $sandbox_validation_url = "https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php";
    
    private $post_data = array();
    
    public function setSandboxMode($mode)
    {
        $this->sandbox = $mode;
    }
    
    public function setPostData($data)
    {
        $this->post_data = $data;
    }
    
    public function getPaymentUrl()
    {
        $url = $this->sandbox ? $this->sandbox_api_url : $this->api_url;
        
        $handle = curl_init();
        curl_setopt($handle, CURLOPT_URL, $url);
        curl_setopt($handle, CURLOPT_TIMEOUT, 30);
        curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($handle, CURLOPT_POST, 1);
        curl_setopt($handle, CURLOPT_POSTFIELDS, $this->post_data);
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false);
        
        $content = curl_exec($handle);
        $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        
        if ($code == 200 && !(curl_errno($handle))) {
            curl_close($handle);
            $response = json_decode($content, true);
            
            if (isset($response['GatewayPageURL']) && $response['GatewayPageURL'] != '') {
                return $response['GatewayPageURL'];
            }
        }
        
        curl_close($handle);
        return false;
    }
    
    public function validatePayment($tran_id)
    {
        $url = $this->sandbox ? $this->sandbox_validation_url : $this->validation_url;
        $url .= "?val_id=" . $tran_id . "&store_id=" . $this->post_data['store_id'] . "&store_passwd=" . $this->post_data['store_passwd'] . "&v=1&format=json";
        
        $handle = curl_init();
        curl_setopt($handle, CURLOPT_URL, $url);
        curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false);
        
        $content = curl_exec($handle);
        $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        
        if ($code == 200 && !(curl_errno($handle))) {
            curl_close($handle);
            $result = json_decode($content, true);
            
            if (isset($result['status']) && $result['status'] == 'VALIDATED') {
                return true;
            }
        }
        
        curl_close($handle);
        return false;
    }
}