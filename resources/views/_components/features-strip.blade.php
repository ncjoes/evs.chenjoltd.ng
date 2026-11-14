<!-- FEATURES -->
<div class="container">
    <div class="row {{$fs_strip_classes??''}}">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="d-flex mb-6 mb-lg-0">
                <i class="fe fe-truck font-size-lg text-primary"></i>
                <div class="ml-6">
                    <h6 class="heading-xxs mb-1">Free shipping</h6>
                    <p class="mb-0 font-size-sm text-muted">
                        All Orders above {{to_currency(30000000,$defaultCurrency->symbol)}}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="d-flex mb-6 mb-lg-0">
                <i class="fe fe-repeat font-size-lg text-primary"></i>
                <div class="ml-6">
                    <h6 class="mb-1 heading-xxs">Free returns</h6>
                    <p class="mb-0 font-size-sm text-muted">
                        Return money within 30 days
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="d-flex mb-6 mb-md-0">
                <i class="fe fe-lock font-size-lg text-primary"></i>
                <div class="ml-6">
                    <h6 class="mb-1 heading-xxs">Secure shopping</h6>
                    <p class="mb-0 font-size-sm text-muted">
                        You're in safe hands
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="d-flex">
                <i class="fe fe-tag font-size-lg text-primary"></i>
                <div class="ml-6">
                    <h6 class="mb-1 heading-xxs">Over {{number_format($products_count)}} Products</h6>
                    <p class="mb-0 font-size-sm text-muted">
                        We have everything you need
                    </p>

                </div>

            </div>

        </div>
    </div>
</div>
