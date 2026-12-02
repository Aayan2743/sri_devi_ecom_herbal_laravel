
@extends('layouts.frontend')

@section('title', 'Contact Us | Sri Devi Herbals')

@section('meta_description', 'Contact Sri Devi Herbals for product enquiries, orders and customer support. We would love to hear from you.')

@section('content')

<!-- HERO SECTION -->
<section class="bg-[#F3F5E9] py-20">
    <div class="max-w-7xl mx-auto px-5 text-center">
        <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
            Get In Touch
        </span>

        <h1 class="text-4xl md:text-6xl font-serif text-[#234A32] mt-5">
            We'd Love to Hear From You
        </h1>

        <p class="text-gray-600 max-w-2xl mx-auto mt-6 leading-8">
            Have a question about our herbal products, orders or services?
            Our team is happy to help you.
        </p>

        <div class="mt-8 text-sm text-gray-500">
            Home <span class="mx-2">/</span>
            <span class="text-[#24583B]">Contact Us</span>
        </div>
    </div>
</section>


<!-- CONTACT INFORMATION -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-5">

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <div class="bg-[#F7F8F1] rounded-2xl p-7 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#E5EDDE] flex items-center justify-center text-2xl">
                    📞
                </div>
                <h3 class="font-semibold text-[#24583B] mt-5">Call Us</h3>
                <p class="text-sm text-gray-500 mt-2">Speak with our team</p>
                <a href="tel:+910000000000" class="text-sm text-[#24583B] font-semibold block mt-3">
                    +91 XXXXX XXXXX
                </a>
            </div>

            <div class="bg-[#F7F8F1] rounded-2xl p-7 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#E5EDDE] flex items-center justify-center text-2xl">
                    ✉️
                </div>
                <h3 class="font-semibold text-[#24583B] mt-5">Email Us</h3>
                <p class="text-sm text-gray-500 mt-2">Send us your enquiry</p>
                <a href="mailto:info@srideviherbals.com" class="text-sm text-[#24583B] font-semibold block mt-3">
                    info@srideviherbals.com
                </a>
            </div>

            <div class="bg-[#F7F8F1] rounded-2xl p-7 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#E5EDDE] flex items-center justify-center text-2xl">
                    📍
                </div>
                <h3 class="font-semibold text-[#24583B] mt-5">Our Location</h3>
                <p class="text-sm text-gray-500 mt-2">Visit our business</p>
                <p class="text-sm text-[#24583B] font-semibold mt-3">
                    Hyderabad, Telangana
                </p>
            </div>

            <div class="bg-[#F7F8F1] rounded-2xl p-7 text-center hover:shadow-lg transition">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#E5EDDE] flex items-center justify-center text-2xl">
                    🕒
                </div>
                <h3 class="font-semibold text-[#24583B] mt-5">Working Hours</h3>
                <p class="text-sm text-gray-500 mt-2">Customer support</p>
                <p class="text-sm text-[#24583B] font-semibold mt-3">
                    Monday – Saturday
                </p>
            </div>

        </div>
    </div>
</section>


<!-- CONTACT FORM -->
<section class="py-16 bg-[#F7F8F1]">
    <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-2 gap-14 items-start">

        <!-- Left content -->
        <div class="pt-5">
            <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
                Contact Our Team
            </span>

            <h2 class="text-3xl md:text-5xl font-serif text-[#234A32] mt-5 leading-tight">
                Let's start a conversation.
            </h2>

            <p class="text-gray-600 leading-8 mt-6">
                Whether you need help choosing a product, want to know more
                about our ingredients or have a question about an order,
                send us a message.
            </p>

            <div class="mt-10 space-y-6">

                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 shrink-0 rounded-full bg-[#E5EDDE] flex items-center justify-center">
                        🌿
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Product Enquiries</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Ask us about our herbal products and ingredients.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 shrink-0 rounded-full bg-[#E5EDDE] flex items-center justify-center">
                        📦
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Order Support</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Get assistance with your orders and deliveries.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 shrink-0 rounded-full bg-[#E5EDDE] flex items-center justify-center">
                        🤝
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#24583B]">Business Enquiries</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Contact us for reseller and business opportunities.
                        </p>
                    </div>
                </div>

            </div>

            <!-- WhatsApp -->
            <a href="https://wa.me/910000000000"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-3 mt-10 bg-[#24583B] text-white px-7 py-4 rounded-full hover:bg-[#183F29] transition">
                <span class="text-xl">💬</span>
                Chat on WhatsApp
            </a>
        </div>


        <!-- Form -->
        <div class="bg-white rounded-3xl p-7 md:p-10 shadow-sm">

            <h3 class="text-2xl font-serif text-[#234A32]">
                Send Us a Message
            </h3>

            <p class="text-sm text-gray-500 mt-2 mb-8">
                Fill in the details below. We'll get back to you.
            </p>

            @if(session('success'))
                <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Your Name *
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Enter your full name" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B] focus:ring-2 focus:ring-green-100">
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address *
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="your@email.com" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B]">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number *
                        </label>
                        <input type="tel" name="phone" value="{{ old('phone') }}"
                            placeholder="Your mobile number" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B]">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Subject *
                    </label>
                    <select name="subject" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-[#24583B]">
                        <option value="">Select enquiry type</option>
                        <option value="Product Enquiry">Product Enquiry</option>
                        <option value="Order Support">Order Support</option>
                        <option value="Delivery Enquiry">Delivery Enquiry</option>
                        <option value="Business Enquiry">Business Enquiry</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Your Message *
                    </label>
                    <textarea name="message" rows="5" required
                        placeholder="Write your message here..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#24583B]">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-[#24583B] text-white py-4 rounded-xl font-semibold hover:bg-[#183F29] transition">
                    Send Message →
                </button>

                <p class="text-xs text-gray-400 text-center">
                    Your information will be used to respond to your enquiry.
                </p>
            </form>
        </div>

    </div>
</section>


<!-- MAP / LOCATION -->
<section class="py-16 bg-white" id="contact-location">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-8">
            <span class="text-xs uppercase tracking-[4px] text-[#9A773D]">
                Find Us
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-[#234A32] mt-4">
                We'd love to connect
            </h2>
        </div>

        <div class="rounded-3xl overflow-hidden bg-[#F3F5E9] p-10 text-center">
            <div class="text-4xl">📍</div>
            <h3 class="text-xl font-semibold text-[#24583B] mt-4">
                Sri Devi Herbals
            </h3>
            <p class="text-gray-500 mt-2">
                Add your verified business address here.
            </p>
        </div>
    </div>
</section>

@endsection
