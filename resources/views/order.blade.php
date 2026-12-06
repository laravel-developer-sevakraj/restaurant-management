@extends('homeleyout')

@section('contant')



<section class="order-section">

    <div class="card order-card">

        <!-- Header -->
        <div class="order-header">

            <div class="order-icon">
                <i class="bi bi-cart-check"></i>
            </div>

            <h2>Order Now</h2>

            <p>Fresh food, great taste. Place your order today!</p>

        </div>


        <!-- Form Body -->
        <div class="order-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="order-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif


            <form action="{{ route('order.store') }}" method="POST">

                @csrf

                <!-- Full Name -->
                <div class="mb-3">

                    <label class="form-label">Full Name</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    @error('name')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Email -->
                <div class="mb-3">

                    <label class="form-label">Email Address</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Enter your email"
                               required>
                    </div>

                    @error('email')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Phone -->
                <div class="mb-3">

                    <label class="form-label">Phone Number</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-telephone"></i>
                        </span>

                        <input type="tel"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone') }}"
                               placeholder="Enter your phone number"
                               required>
                    </div>

                    @error('phone')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Product -->
                <div class="mb-3">

                    <label class="form-label">Product Name</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-box-seam"></i>
                        </span>

                        <input type="text"
                               name="product"
                               class="form-control"
                               value="{{ old('product') }}"
                               placeholder="Enter product name"
                               required>
                    </div>

                    @error('product')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Quantity -->
                <div class="mb-3">

                    <label class="form-label">Quantity</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-basket"></i>
                        </span>

                        <input type="number"
                               name="quantity"
                               class="form-control"
                               value="{{ old('quantity', 1) }}"
                               min="1"
                               required>
                    </div>

                    @error('quantity')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Address -->
                <div class="mb-4">

                    <label class="form-label">Delivery Address</label>

                    <textarea name="message"
                              class="form-control"
                              rows="4"
                              placeholder="Enter your complete delivery address"
                              required>{{ old('message') }}</textarea>

                    @error('message')
                        <div class="order-error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- Submit Button -->
                <button type="submit" class="btn order-btn">

                    <i class="bi bi-cart-plus me-2"></i>
                    Place Order

                </button>

            </form>

        </div>

    </div>

</section>

@endsection