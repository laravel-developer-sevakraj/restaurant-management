
@extends('homeleyout')

@section('contant')

<!-- ================= CONTACT HERO ================= -->
<section class="contact-hero py-5">
    <div class="container text-center">
        <span class="badge bg-success mb-3">GET IN TOUCH</span>

        <h1 class="display-5 fw-bold">
            Contact <span class="text-success">Sarab Fast Food And Restorent</span>
        </h1>

        <p class="text-muted mt-3">
            Restorent ya Fast Food se related kisi bhi information ke liye
            humse contact karein.
        </p>
    </div>
</section>


<!-- ================= CONTACT SECTION ================= -->
<section class="py-5">
    <div class="container">

        <div class="row g-5">

            <!-- LEFT SIDE -->
            <div class="col-lg-5">

                <h2 class="fw-bold mb-4">
                    Let's Talk With Us
                </h2>

                <p class="text-muted mb-4">
                    Aapke questions, suggestions aur Restorent related queries
                    ke liye hume message bhej sakte hain.
                </p>

                <!-- Address -->
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="bi bi-geo-alt-fill text-success fs-3"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Our Address</h5>
                        <p class="text-muted mb-0">
                            Varanasi, Uttar Pradesh, India
                        </p>
                    </div>
                </div>

                <!-- Email -->
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="bi bi-envelope-fill text-success fs-3"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Email</h5>
                        <p class="text-muted mb-0">
                            info@greenfarm.com
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="bi bi-telephone-fill text-success fs-3"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Phone</h5>
                        <p class="text-muted mb-0">
                            +91 98765 43210
                        </p>
                    </div>
                </div>

            </div>


            <!-- RIGHT SIDE FORM -->
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm p-4">

                    <h3 class="fw-bold mb-4">
                        Send Us a Message
                    </h3>
                     @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
                    <form action="{{ route('contact.store') }}" method="POST">

                        @csrf

                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Your Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    value="{{ old('name') }}"
                               required >
                            </div>


                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="{{ old('email') }}" required
                                >
                            </div>


                            <!-- Subject -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    name="subject"
                                    class="form-control"
                                    placeholder="Enter subject"
                                    value="{{ old('subject') }}" required
                                >
                            </div>


                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Phone Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control" required
                                    placeholder="Enter phone number"
                                    value="{{ old('phone') }}"
                                >
                            </div>


                            <!-- Message -->
                            <div class="col-12 mb-3">
                                <label class="form-label">
                                    Your Message
                                </label>

                                <textarea
                                    name="message"
                                    rows="5"
                                    class="form-control"
                                    placeholder="Write your message..."required
                                >{{ old('message') }}</textarea>
                            </div>


                            <!-- Button -->
                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-success px-4 py-2"
                                >
                                    <i class="bi bi-send-fill me-2"></i>
                                    Send Message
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

