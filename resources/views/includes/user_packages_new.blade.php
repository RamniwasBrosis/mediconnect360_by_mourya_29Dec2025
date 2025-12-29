<div class="paypackages"> 
    <!---four-paln-->
    <div class="four-plan mb-4">
        <h3>Jobseeker Packages</h3>
        <div class="row">
            @foreach($packages as $package)
            <div class="col-md-4 col-sm-6 col-xs-12">
                <ul class="boxes">
                    <li class="plan-name">{{$package->package_title}}</li>
                    <li>
                        <div class="main-plan">
                            <div class="plan-price1-1">$</div>
                            <div class="plan-price1-2">{{$package->package_price}}</div>
                            <div class="clearfix"></div>
                        </div>
                    </li>
                    <li class="plan-pages">{{__('Can apply on jobs')}} : {{$package->package_num_listings}}</li>
                    <li class="plan-pages">{{__('Package Duration')}} : {{$package->package_num_days}} Days</li>
                    
                    @if($package->package_price > 0)                    
                        @if((bool)$siteSetting->is_paystack_active)
                            <li class="order"><a href="javascript:void(0)" onclick="checkPaymentGateway('paystack', '{{!empty($siteSetting->paystack_key) && !empty($siteSetting->paystack_secret)}}', '{{route('paystack.order.form', [$package->id, 'new'])}}')"><i class="fas fa-credit-card" aria-hidden="true"></i> {{__('Pay with Paystack')}}</a></li>
                        @endif
                        @if((bool)$siteSetting->is_paypal_active)
                            <li class="order paypal"><a href="javascript:void(0)" onclick="checkPaymentGateway('paypal', '{{!empty($siteSetting->paypal_client_id) && !empty($siteSetting->paypal_secret)}}', '{{route('order.package', $package->id)}}')"><i class="fab fa-cc-paypal" aria-hidden="true"></i> {{__('Pay with PayPal')}}</a></li>
                        @endif
                        @if((bool)$siteSetting->is_stripe_active)
                            <li class="order"><a href="javascript:void(0)" onclick="checkPaymentGateway('stripe', '{{!empty($siteSetting->stripe_key) && !empty($siteSetting->stripe_secret)}}', '{{route('stripe.order.form', [$package->id, 'new'])}}')"><i class="fab fa-cc-stripe" aria-hidden="true"></i> {{__('Pay with Stripe')}}</a></li>
                        @endif
                        @if((bool)$siteSetting->is_razorpay_active)
                            <li class="order"><a href="javascript:void(0)" onclick="checkPaymentGateway('razorpay', '{{!empty($siteSetting->razorpay_key) && !empty($siteSetting->razorpay_secret)}}', '{{route('razorpay.order.form', [$package->id, 'new'])}}')"><i class="fas fa-credit-card" aria-hidden="true"></i> {{__('Pay with Razorpay')}}</a></li>
                        @endif
                        @if((bool)$siteSetting->is_paytm_active)
                            <li class="order"><a href="javascript:void(0)" onclick="checkPaymentGateway('paytm', '{{!empty($siteSetting->paytm_merchant_key) && !empty($siteSetting->paytm_merchant_id)}}', '{{route('paytm.order.form', [$package->id, 'new'])}}')"><i class="fas fa-credit-card" aria-hidden="true"></i> {{__('Pay with Paytm')}}</a></li>
                        @endif
                        @if((bool)$siteSetting->is_payu_active)
                            <li class="order payu"><a href="javascript:void(0)" onclick="checkPaymentGateway('payu', '{{!empty($siteSetting->payu_money_key) && !empty($siteSetting->salt)}}', '{{route('payu.order.package', ['package_id='.$package->id, 'type=new'])}}')">{{__('Pay with PayU')}}</a></li>
                        @endif                   
                    @else
                    <li class="order paypal"><a href="{{route('order.free.package', $package->id)}}">{{__('Subscribe Free Package')}}</a></li>
                    @endif
                    
                </ul>
            </div>
            @endforeach
        </div>
    </div>
    <!---end four-paln--> 
</div>

<!-- Payment Gateway Error Modal -->
<div class="modal fade" id="paymentGatewayErrorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{__('Payment Gateway Error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <p id="paymentGatewayErrorMsg"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{__('Close')}}</button>
            </div>
        </div>
    </div>
</div>

<script>
function checkPaymentGateway(gateway, isConfigured, redirectUrl) {
    // Close the payment selection modal
    bootstrap.Modal.getInstance(document.querySelector('.modal.show')).hide();
    
    if (isConfigured === '1') {
        window.location.href = redirectUrl;
    } else {
        document.getElementById('paymentGatewayErrorMsg').innerHTML = '{{__("This payment gateway is not properly configured. Please contact the administrator.")}}';
        new bootstrap.Modal(document.getElementById('paymentGatewayErrorModal')).show();
    }
}
</script>
