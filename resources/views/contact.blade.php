@include('partials.header')
@include('partials.navbar')

<section class="contact-section">

    <div class="contact-container">

        <div class="contact-info">

            <span class="contact-subtitle">
                GET IN TOUCH
            </span>

            <h1>Contact Us</h1>

            <p>
                Have a question, suggestion, or need help?
                Feel free to contact us. We would love to hear from you.
            </p>

            <div class="contact-details">

                <div class="contact-detail">
                    <strong>Email</strong>
                    <span>info@example.com</span>
                </div>

                <div class="contact-detail">
                    <strong>Phone</strong>
                    <span>+92 300 1234567</span>
                </div>

                <div class="contact-detail">
                    <strong>Address</strong>
                    <span>Karachi, Pakistan</span>
                </div>

            </div>

        </div>


        <div class="contact-form-box">

            <h2 style="color: #d8f3dc;">Send Us a Message</h2>

            <form action="#" method="POST">

                @csrf

                <div class="form-group">
                    <label style="color: #d8f3dc;">Your Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label style="color: #d8f3dc;">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label style="color: #d8f3dc;">Subject</label>

                    <input
                        type="text"
                        name="subject"
                        placeholder="Enter subject"
                        required
                    >
                </div>

                <div class="form-group">
                    <label style="color: #d8f3dc;">Message</label>

                    <textarea
                        name="message"
                        rows="6"
                        placeholder="Write your message..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="btn btn-outline-success w-100">
                    Send Message
                </button>

            </form>

        </div>

    </div>

</section>

@include('partials.footer')