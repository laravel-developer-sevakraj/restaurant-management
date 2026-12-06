@extends('homeleyout')

@section('contant')




<!-- RESERVATION SECTION START -->

<section id="reservation">

    <div class="container">

        <!-- Heading -->

        <div class="text-center mb-5" data-aos="fade-up">

            <span class="slbl">Book a Table</span>

            <h2 class="stitle">
                Make a <span>Reservation</span>
            </h2>

            <div class="sline"></div>

            <p class="sdesc mx-auto" style="max-width:480px;">
                Reserve your table for a memorable dining experience.
                We recommend booking 24 hours in advance for weekend evenings.
            </p>

        </div>


        <div class="row g-4 reservation-row">

            <!-- CONTACT INFO -->

            <div class="col-lg-4" data-aos="fade-right">

                <div class="reservation-info">

                    <h4>Contact Info</h4>

                    <p class="reservation-desc">
                        We're happy to help you plan the perfect dining experience.
                    </p>

                    <div class="reservation-details">

                        <div class="reservation-item">

                            <div class="reservation-icon">
                                <i class="fas fa-clock"></i>
                            </div>

                            <div>
                                <strong>Opening Hours</strong>
                                <span>Wed - Sun, 9 AM - 11 PM</span>
                            </div>

                        </div>


                        <div class="reservation-item">

                            <div class="reservation-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>

                            <div>
                                <strong>Call for Booking</strong>
                                <span>+1 (800) 123-4567</span>
                            </div>

                        </div>


                        <div class="reservation-item">

                            <div class="reservation-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <div>
                                <strong>Group Dining</strong>
                                <span>Special menus for 10+ guests</span>
                            </div>

                        </div>


                        <div class="reservation-item">

                            <div class="reservation-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>

                            <div>
                                <strong>Location</strong>
                                <span>42 Flavor Street, NY</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RESERVATION FORM -->

            <div class="col-lg-8" data-aos="fade-left">

                <div class="fcard">


                    <!-- SUCCESS MESSAGE -->

                    @if(session('success'))

                        <div class="reservation-success">

                            <div class="success-icon">
                                <i class="fas fa-check"></i>
                            </div>

                            <div class="success-content">

                                <h5>Reservation Successful!</h5>

                                <p>{{ session('success') }}</p>

                            </div>

                            <button type="button"
                                class="success-close"
                                onclick="this.parentElement.remove()">
                                &times;
                            </button>

                        </div>

                    @endif


                    <!-- FORM START -->

                    <form
                        action="{{ route('reservation.store') }}"
                        method="POST"
                        class="reservation-form">

                        @csrf

                        <div class="row g-3">

                            <!-- NAME -->

                            <div class="col-sm-6">

                                <label class="flbl">Full Name *</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="fctrl"
                                    placeholder="John Doe"
                                    value="{{ old('name') }}"
                                    required>

                            </div>


                            <!-- PHONE -->

                            <div class="col-sm-6">

                                <label class="flbl">Phone Number *</label>

                                <input
                                    type="tel"
                                    name="phone"
                                    class="fctrl"
                                    placeholder="Enter phone number"
                                    value="{{ old('phone') }}"
                                    required>

                            </div>


                            <!-- EMAIL -->

                            <div class="col-sm-6">

                                <label class="flbl">Email Address *</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="fctrl"
                                    placeholder="Enter email address"
                                    value="{{ old('email') }}"
                                    required>

                            </div>


                            <!-- GUESTS -->

                            <div class="col-sm-6">

                                <label class="flbl">Number of Guests *</label>

                                <select name="guests" class="fctrl" required>

                                    <option value="1 Person">1 Person</option>
                                    <option value="2 People">2 People</option>
                                    <option value="3 - 4 People">3 - 4 People</option>
                                    <option value="5 - 6 People">5 - 6 People</option>
                                    <option value="7 - 10 People">7 - 10 People</option>
                                    <option value="10+ People">10+ People</option>

                                </select>

                            </div>


                            <!-- DATE -->

                            <div class="col-sm-6">

                                <label class="flbl">Date *</label>

                                <input
                                    type="date"
                                    name="date"
                                    class="fctrl"
                                    value="{{ old('date') }}"
                                    required>

                            </div>


                            <!-- TIME -->

                            <div class="col-sm-6">

                                <label class="flbl">Time *</label>

                                <select name="time" class="fctrl" required>

                                    <option value="09:00 AM">09:00 AM</option>
                                    <option value="10:00 AM">10:00 AM</option>
                                    <option value="11:00 AM">11:00 AM</option>
                                    <option value="12:00 PM">12:00 PM</option>
                                    <option value="01:00 PM">01:00 PM</option>
                                    <option value="02:00 PM">02:00 PM</option>
                                    <option value="06:00 PM">06:00 PM</option>
                                    <option value="07:00 PM">07:00 PM</option>
                                    <option value="08:00 PM">08:00 PM</option>

                                </select>

                            </div>


                            <!-- SPECIAL REQUESTS -->

                            <div class="col-12">

                                <label class="flbl">Special Requests</label>

                                <textarea
                                    name="special_requests"
                                    class="fctrl"
                                    placeholder="Any special requirements?"
                                >{{ old('special_requests') }}</textarea>

                            </div>


                            <!-- BUTTON -->

                            <div class="col-12">

                                <button type="submit" class="btn-red">
                                    Confirm Reservation
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection