@extends('layouts.real')

@section('title', $pageHeading ?? 'Plans')

@section('content')
<style>
.sec-title {
    position: relative;
    margin-bottom: 26px;
}

.sec-title .title {
    position: relative;
    display: block;
    font-size: 16px;
    line-height: 1em;
    color: #ff8a01;
    font-weight: 500;
    background: rgb(247, 0, 104);
    background: -moz-linear-gradient(to left,
            rgba(247, 0, 104, 1) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    background: -webkit-linear-gradient(to left,
            rgba(247, 0, 104, 1) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    background: linear-gradient(to left,
            rgba(247, 0, 104) 0%,
            rgba(68, 16, 102, 1) 25%,
            rgba(247, 0, 104, 1) 75%,
            rgba(68, 16, 102, 1) 100%);
    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#F70068', endColorstr='#441066', GradientType=1);
    color: transparent;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-transform: uppercase;
    letter-spacing: 5px;
    margin-bottom: 15px;
}

.sec-title h2 {
    position: relative;
    display: inline-block;
    font-size: 28px;
    line-height: 1.2em;
    color: #1e1f36;
    font-weight: 700;
}

.sec-title .text {
    position: relative;
    font-size: 16px;
    line-height: 28px;
    color: #888888;
    margin-top: 30px;
}

.sec-title.light h2,
.sec-title.light .title {
    color: #ffffff;
    -webkit-text-fill-color: inherit;
}

.pricing-section {
    position: relative;
    padding: 100px 0 80px;
    overflow: hidden;
}

.pricing-section .outer-box {
    max-width: 1100px;
    margin: 0 auto;
}

.pricing-section .row {
    margin: 0 -30px;
}

.pricing-block {
    position: relative;
    padding: 0 25px;
    margin-bottom: 40px;
}

.pricing-block .inner-box {
    position: relative;
    background-color: #ffffff;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    padding: 0 0 30px;
    max-width: 370px;
    margin: 0 auto;
    border-bottom: 20px solid #40cbb4;
}

.pricing-block .icon-box {
    position: relative;
    padding: 50px 30px 0;
    background-color: #40cbb4;
    text-align: center;
}

.pricing-block .icon-box:before {
    position: absolute;
    left: 0;
    bottom: 0;
    height: 75px;
    width: 100%;
    border-radius: 50% 50% 0 0;
    background-color: #ffffff;
    content: "";
}

.pricing-block .icon-box .icon-outer {
    position: relative;
    height: 150px;
    width: 150px;
    background-color: #ffffff;
    border-radius: 50%;
    margin: 0 auto;
    padding: 10px;
}

.pricing-block .icon-box i {
    position: relative;
    display: block;
    height: 85px;
    width: 85px;
    line-height: 71px;
    border: 5px solid #40cbb4;
    border-radius: 50%;
    font-size: 50px;
    color: #40cbb4;
    -webkit-transition: all 600ms ease;
    -ms-transition: all 600ms ease;
    -o-transition: all 600ms ease;
    -moz-transition: all 600ms ease;
    transition: all 600ms ease;
    margin: auto;
}

.pricing-block .inner-box:hover .icon-box i {
    transform: rotate(360deg);
}

.pricing-block .price-box {
    position: relative;
    text-align: center;
    padding: 0 10px 1px;
    flex-direction: column;
    gap: 6px !important;
    top: -20px;
}

.pricing-block .title {
    position: relative;
    display: block;
    font-size: 19px;
    line-height: 1.2em;
    color: #222222;
    font-weight: 600;
}

.pricing-block .price {
    display: block;
    font-size: 30px;
    color: #222222;
    font-weight: 700;
    color: #40cbb4;
}

.pricing-block .features {
    position: relative;
    max-width: 100%;
    margin: 0 auto 20px;
    padding: 0 13px 0;
    min-height: 285px;
}

.pricing-block .features li {
    position: relative;
    display: block;
    font-size: 14px;
    line-height: 30px;
    color: #848484;
    font-weight: 500;
    padding: 5px 0;
    padding-left: 0px;
    border-bottom: 1px dashed #dddddd;
}


.pricing-block .features li a {
    color: #848484;
}

.pricing-block .features li:last-child {
    border-bottom: 0;
}

.pricing-block .btn-box {
    position: relative;
    text-align: center;
}

.pricing-block .btn-box a {
    position: relative;
    display: inline-block;
    font-size: 14px;
    line-height: 25px;
    color: #ffffff;
    font-weight: 500;
    padding: 8px 30px;
    background-color: #40cbb4;
    border-radius: 10px;
    border-top: 2px solid transparent;
    border-bottom: 2px solid transparent;
    -webkit-transition: all 400ms ease;
    -moz-transition: all 400ms ease;
    -ms-transition: all 400ms ease;
    -o-transition: all 400ms ease;
    transition: all 300ms ease;
}

.pricing-block .btn-box a:hover {
    color: #ffffff;
}

.pricing-block .inner-box:hover .btn-box a {
    color: #40cbb4;
    background: none;
    border-radius: 0px;
    border-color: #40cbb4;
}

.pricing-block:nth-child(2) .icon-box i,
.pricing-block:nth-child(2) .inner-box,
.pricing-block:nth-child(5) .icon-box i,
.pricing-block:nth-child(5) .inner-box  {
    border-color: #1d95d2;
}

.pricing-block:nth-child(2) .btn-box a,
.pricing-block:nth-child(2) .icon-box,
.pricing-block:nth-child(5) .btn-box a,
.pricing-block:nth-child(5) .icon-box {
    background-color: #1d95d2;
}

.pricing-block:nth-child(2) .inner-box:hover .btn-box a,
.pricing-block:nth-child(5) .inner-box:hover .btn-box a {
    color: #1d95d2;
    background: none;
    border-radius: 0px;
    border-color: #1d95d2;
}

.pricing-block:nth-child(2) .icon-box i,
.pricing-block:nth-child(2) .price,
.pricing-block:nth-child(5) .icon-box i,
.pricing-block:nth-child(5) .price {
    color: #1d95d2;
}

.pricing-block:nth-child(3) .icon-box i,
.pricing-block:nth-child(3) .inner-box {
    border-color: #ffc20b;
}

.pricing-block:nth-child(3) .btn-box a,
.pricing-block:nth-child(3) .icon-box {
    background-color: #ffc20b;
}

.pricing-block:nth-child(3) .icon-box i,
.pricing-block:nth-child(3) .price {
    color: #ffc20b;
}

.pricing-block:nth-child(3) .inner-box:hover .btn-box a {
    color: #ffc20b;
    background: none;
    border-radius: 0px;
    border-color: #ffc20b;
}

.pricing-block.pricing-block--free .inner-box {
    border-color: #6f5bd3;
}

.pricing-block.pricing-block--free .icon-box,
.pricing-block.pricing-block--free .btn-box a {
    background-color: #6f5bd3;
}

.pricing-block.pricing-block--free .icon-box i,
.pricing-block.pricing-block--free .price {
    border-color: #6f5bd3;
    color: #6f5bd3;
}

.pricing-block.pricing-block--free .inner-box:hover .btn-box a {
    color: #6f5bd3;
    background: none;
    border-radius: 0;
    border-color: #6f5bd3;
}

@media screen and (max-width: 991px) {
    .property-list-container {
        padding-top: 10px !important;
    }
    .sec-title h2 {
            font-size: 23px;
    }

}
@media screen and (max-width: 768px) { 
    .sec-title h2 {
            font-size: 19px;
    }
    .sec-title .title {
            font-size: 14px;
    }

}
</style>
<div class="main-wrapbody">
    <div class="smart-filter__dropdown topAreaUnit">
        <div class="bottom-sticky-filter__close"></div>
        <div class="filter__common__component  clearfix">
            <div class="filter__common__component__names">Covered Area&nbsp;(sqft)<div class="covered-tool-tip"><span
                        class="covered-tool-tip__i"></span></div>
            </div>
            <div class="filter-covered-component  clearfix">
                <div class="filter-covered-wrap">
                    <div class="filter__common__component clearfix">
                        <div class="filter-budget">
                            <div class="filter-budget__fieldset">
                                <div class="filter-budget__fieldset__min-max min"><select class="filter-budget__select">
                                        <option value="0">Min</option>
                                        <option value="100"> 100</option>
                                        <option value="200"> 200</option>
                                        <option value="300"> 300</option>

                                    </select>
                                    <div class="filter-budget__fieldset__input">Min</div>
                                </div>
                                <div class="filter-budget__fieldset__to">to</div>
                                <div class="filter-budget__fieldset__min-max max"><select class="filter-budget__select">
                                        <option value="max">Max</option>
                                        <option value="100"> 100</option>
                                        <option value="200"> 200</option>
                                        <option value="300"> 300</option>
                                        <option value="400"> 400</option>
                                        <option value="500"> 500</option>

                                    </select>
                                    <div class="filter-budget__fieldset__input">Max</div>
                                </div>
                            </div>
                            <div class="filter-budget__slider-wrap">
                                <div class="filter-budget__range--filler" style="left: 0%; right: 0%;"></div><input
                                    class="filter-budget__range budget-min" name="budgetRangeMin" type="range" min="0"
                                    max="50000" step="100" value="0"><input class="filter-budget__range budget-max"
                                    name="budgetRangeMax" type="range" min="0" max="50000" step="100" value="50000">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-srp__action--btn bottom-sticky-filter__btn-apply">Apply</div>
    </div>

    <div class="container-fluid property-list-container">
        <section class="pricing-section">
            <div class="sec-title text-center">
                <span class="title">{{ $pageKicker }}</span>
                <h2>{{ $pageHeading }}</h2>
            </div>

            <div class="outer-box">
                <div class="row">
                    @forelse($plans as $plan)
                    <div class="pricing-block {{ $plan->plan_type === 'Free' ? 'pricing-block--free' : '' }} col-lg-4 col-md-6 col-sm-12 wow fadeInUp"
                        @if($loop->index % 3 === 1) data-wow-delay="400ms" @elseif($loop->index % 3 === 2) data-wow-delay="800ms" @endif>
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="{{ $plan->icon }}"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title">{{ strtoupper($plan->plan_type) }}</div>
                                <h4 class="price">{{ $currency === 'INR' ? '₹' : '$' }}{{ number_format((float) $plan->price, 2) }}</h4>
                                @if($plan->view_limit !== null)
                                <div class="price-mdl">
                                    <span>Number of Views:- {{ number_format($plan->view_limit) }}</span>
                                </div>
                                @endif
                            </div>
                            <ul class="features">
                                @foreach($plan->features ?? [] as $feature)
                                <li class="{{ !empty($feature['included']) ? 'true' : 'false' }}">
                                    <i class="las {{ !empty($feature['included']) ? 'la-check-circle' : 'la-times-circle' }}"></i>
                                    {{ $feature['text'] ?? '' }}
                                </li>
                                @endforeach
                            </ul>
                            <div class="btn-box">
                                @if((float) $plan->price > 0)
                                <a href="#" class="theme-btn js-plan-payment"
                                    data-plan-id="{{ $plan->id }}"
                                    data-plan-name="{{ $plan->plan_type }}"
                                    data-order-url="{{ route('create-order') }}"
                                    data-verify-url="{{ route('payment-success') }}">{{ $plan->button_label }}</a>
                                @else
                                <a href="{{ $plan->button_url ?: route('contact') }}" class="theme-btn">{{ $plan->button_label }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <p class="mb-3">There are no plans available right now.</p>
                        <a href="{{ route('contact') }}" class="theme-btn">Contact us</a>
                    </div>
                    @endforelse
                </div>
            </div>
            <div id="plan-payment-status" class="d-none mt-4" role="status" aria-live="polite"></div>
        </section>

    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var statusBox = document.getElementById('plan-payment-status');
    var busyButton = null;

    function showStatus(message, type) {
        statusBox.textContent = message;
        statusBox.className = 'alert alert-' + type + ' mt-4';
    }

    function releaseButton() {
        if (!busyButton) {
            return;
        }

        busyButton.classList.remove('disabled');
        busyButton.setAttribute('aria-disabled', 'false');
        busyButton = null;
    }

    async function postJson(url, payload) {
        var response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN || ''
            },
            body: JSON.stringify(payload)
        });
        var data;

        try {
            data = await response.json();
        } catch (error) {
            throw new Error('The payment service returned an invalid response. Please try again.');
        }

        if (!response.ok) {
            var message = data.error || data.message;
            if (!message && data.errors) {
                var firstErrorKey = Object.keys(data.errors)[0];
                message = firstErrorKey && data.errors[firstErrorKey][0];
            }
            throw new Error(message || 'Unable to process the payment request. Please try again.');
        }

        return data;
    }

    document.querySelectorAll('.js-plan-payment').forEach(function (button) {
        button.addEventListener('click', async function (event) {
            event.preventDefault();

            if (busyButton) {
                return;
            }

            if (typeof window.Razorpay !== 'function') {
                showStatus('Razorpay could not be loaded. Please try again later.', 'danger');
                return;
            }

            busyButton = button;
            button.classList.add('disabled');
            button.setAttribute('aria-disabled', 'true');

            try {
                var order = await postJson(button.dataset.orderUrl, {
                    plan_id: Number(button.dataset.planId)
                });

                if (!order.id || !order.key || !order.amount || !order.currency) {
                    throw new Error('The payment order response is incomplete. Please try again.');
                }

                var paymentFinished = false;
                var checkout = new window.Razorpay({
                    key: order.key,
                    amount: order.amount,
                    currency: order.currency,
                    name: '99 Hogar',
                    description: button.dataset.planName + ' plan',
                    order_id: order.id,
                    handler: async function (payment) {
                        paymentFinished = true;
                        try {
                            var verification = await postJson(button.dataset.verifyUrl, {
                                razorpay_order_id: payment.razorpay_order_id,
                                razorpay_payment_id: payment.razorpay_payment_id,
                                razorpay_signature: payment.razorpay_signature
                            });

                            if (verification.status !== true) {
                                throw new Error('Payment could not be verified.');
                            }

                            showStatus('Payment verified successfully. This payment does not activate the plan yet.', 'success');
                        } catch (error) {
                            showStatus(
                                'Payment was received, but verification failed. Contact support with payment ID ' +
                                (payment.razorpay_payment_id || '') + '. ' + error.message,
                                'danger'
                            );
                        } finally {
                            releaseButton();
                        }
                    },
                    modal: {
                        ondismiss: function () {
                            releaseButton();
                            if (!paymentFinished) {
                                showStatus('The payment window was closed. No plan was activated.', 'warning');
                            }
                        }
                    }
                });

                checkout.on('payment.failed', function (result) {
                    paymentFinished = true;
                    showStatus(
                        result.error && result.error.description
                            ? result.error.description
                            : 'Payment failed. Please try again.',
                        'danger'
                    );
                    releaseButton();
                });

                checkout.open();
            } catch (error) {
                showStatus(error.message || 'Unable to start payment. Please try again.', 'danger');
                releaseButton();
            }
        });
    });
})();
</script>

@endsection