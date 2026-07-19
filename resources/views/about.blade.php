@extends('layouts.app')

@section('content')
<!-- About Us Section -->
<section id="about" class="about-us">
    <div class="container">
        <header class="about-header">
            <h2>About DOP</h2>
            <p class="subtitle">Discover the future of digital commerce</p>
        </header>

        <!-- About Content -->
        <div class="about-content">
            <div class="about-text">
                <h3>Who We Are</h3>
                <p>DigitalOnlineProducts (DOP) is a pioneering e-commerce platform revolutionizing how buyers and sellers connect. We specialize in unprocessed food products—cassava, stockfish, plantain, rice, beans, honey, cashew nuts, palm oil, and crayfish—delivered seamlessly via cutting-edge digital solutions.</p>
                <p>Our mission is to empower entrepreneurs by providing tools to create online stores, drive sales, and earn profits efficiently. Leveraging the power of the internet, we break down barriers of time and distance, making commerce accessible to everyone, everywhere.</p>
            </div>
            <div class="about-visual">
                <div class="visual-wrapper">
                    <svg viewBox="0 0 200 200" class="about-svg">
                        <path d="M50 150 H150 M50 150 L40 170 H160 L150 150 M60 130 H140 V150 H60 Z" fill="none" stroke="#F26A00" stroke-width="5"/>
                        <circle cx="60" cy="170" r="12" fill="none" stroke="#F26A00" stroke-width="5"/>
                        <circle cx="140" cy="170" r="12" fill="none" stroke="#F26A00" stroke-width="5"/>
                        <path d="M100 100 V130 M90 110 H110" fill="none" stroke="#F26A00" stroke-width="5"/>
                    </svg>
                    <img src="https://verk.store/hpeciai/2a3b737768748d6c930d340b42ba6f05/eng_pl_Wireless-gamepad-pad-for-android-ios-phones-2987_1.jpg" alt="Unprocessed Food Products" class="about-image">
                </div>
            </div>
        </div>

        <!-- Mission & Benefits -->
        <div class="about-grid">
            <div class="about-mission fade-in">
                <h3><i class="fas fa-bullseye"></i> Our Mission</h3>
                <p>We’re here to transform e-commerce by making it simple, profitable, and sustainable. Our goal is to empower global entrepreneurs with a platform that turns digital opportunities into real earnings while promoting trade in unprocessed goods.</p>
            </div>
            <div class="about-benefits fade-in">
                <h3><i class="fas fa-star"></i> Why Choose Us?</h3>
                <ul class="benefits-list">
                    <li><i class="fas fa-globe"></i> Sell anytime, anywhere—online stores, websites, or social media.</li>
                    <li><i class="fas fa-money-bill-wave"></i> Daily payouts for consistent cash flow.</li>
                    <li><i class="fas fa-box-open"></i> No physical inventory—just digital convenience.</li>
                    <li><i class="fas fa-users"></i> Earn more with our lucrative referral program.</li>
                </ul>
            </div>
        </div>

        <!-- Earning Steps -->
        <div class="about-earning">
            <h3>Simple Ways to Earn</h3>
            <div class="earning-steps">
                <div class="step-item">
                    <span class="step-number">1</span>
                    <h4>Sign Up</h4>
                    <p>Create your account on our website.</p>
                </div>
                <div class="step-item">
                    <span class="step-number">2</span>
                    <h4>Generate Credentials</h4>
                    <p>Set up a secure username and password.</p>
                </div>
                <div class="step-item">
                    <span class="step-number">3</span>
                    <h4>Fund Your Store</h4>
                    <p>Invest ₦2,000–₦5,000,000 for 30%-50% returns in 3-5 days.</p>
                </div>
                <div class="step-item">
                    <span class="step-number">4</span>
                    <h4>Sell Products</h4>
                    <p>Market unprocessed goods via digital channels.</p>
                </div>
                <div class="step-item">
                    <span class="step-number">5</span>
                    <h4>Get Paid</h4>
                    <p>Watch your profits roll in daily!</p>
                </div>
            </div>
            <p class="earning-note"><em>Note:</em> Returns vary based on market trends and performance.</p>
        </div>

        <!-- CTA Container -->
        <div class="about-cta-container">
            <div class="about-referral-card">
                <svg viewBox="0 0 100 100" class="cta-icon">
                    <circle cx="50" cy="30" r="15" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <path d="M50 45 V70" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <circle cx="30" cy="80" r="10" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <circle cx="70" cy="80" r="10" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <path d="M40 65 L60 65" fill="none" stroke="#F26A00" stroke-width="4"/>
                </svg>
                <h3>Grow with Referrals</h3>
                <p>Invite friends and earn <strong>5%-10% commission</strong> per referral. Our community thrives on connections—join us and amplify your success!</p>
                <a href="#" class="cta-btn referral-btn">Learn More</a>
            </div>
            <div class="about-partnership-card">
                <svg viewBox="0 0 100 100" class="cta-icon">
                    <path d="M20 60 Q30 50 40 60 L60 40 Q70 30 80 40" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <path d="M40 60 L30 70 M60 40 L70 50" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <circle cx="20" cy="60" r="5" fill="none" stroke="#F26A00" stroke-width="4"/>
                    <circle cx="80" cy="40" r="5" fill="none" stroke="#F26A00" stroke-width="4"/>
                </svg>
                <h3>Partner with Us</h3>
                <p>Suppliers and digital experts—join our network to expand your reach and revenue in a sustainable, innovative ecosystem.</p>
                <a href="#" class="cta-btn partnership-btn">Get in Touch</a>
            </div>
        </div>
    </div>
</section>

<style>
    /* About Us Section */
    .about-us {
        padding: 100px 0;
        background: linear-gradient(135deg, #F9FAFB 0%, #EDE9FE 100%);
        position: relative;
        overflow: hidden;
    }
    .about-header {
        text-align: center;
        margin-bottom: 60px;
    }
    .about-header h2 {
        color: #F26A00;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }
    .about-header .subtitle {
        color: #551A8A;
        font-size: clamp(1rem, 2vw, 1.25rem);
        font-weight: 500;
        opacity: 0.9;
    }

    /* About Content */
    .about-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        background: #FFFFFF;
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.6s ease-out;
    }
    .about-text h3 {
        color: #1F2937;
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        margin-bottom: 20px;
    }
    .about-text p {
        color: #4B5563;
        font-size: clamp(0.95rem, 1.5vw, 1.15rem);
        line-height: 1.7;
        margin-bottom: 15px;
    }
    .about-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .visual-wrapper {
        position: relative;
        width: 100%;
        max-width: 350px;
    }
    .about-svg {
        width: 100%;
        height: auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1;
        transition: transform 0.4s ease;
    }
    .about-visual:hover .about-svg {
        transform: translate(-50%, -50%) rotate(20deg);
    }
    .about-image {
        width: 100%;
        border-radius: 15px;
        border: 3px solid #F26A00;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        transition: transform 0.4s ease;
        position: relative;
        z-index: 2;
    }
    .about-visual:hover .about-image {
        transform: scale(1.06);
    }

    /* Mission & Benefits */
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin: 50px 0;
    }
    .about-mission, .about-benefits {
        background: #FFFFFF;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .about-mission:hover, .about-benefits:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }
    .about-mission h3, .about-benefits h3 {
        color: #551A8A;
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .about-mission h3 i, .about-benefits h3 i {
        color: #F26A00;
        font-size: 1.6rem;
    }
    .about-mission p {
        color: #4B5563;
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        line-height: 1.7;
    }
    .benefits-list {
        list-style: none;
        padding: 0;
    }
    .benefits-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #1F2937;
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        margin-bottom: 15px;
        transition: color 0.3s ease;
    }
    .benefits-list li:hover {
        color: #F26A00;
    }
    .benefits-list li i {
        color: #F26A00;
        font-size: 1.3rem;
    }

    /* Earning Steps */
    .about-earning {
        background: #F9FAFB;
        padding: 50px;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        text-align: center;
        margin: 50px 0;
    }
    .about-earning h3 {
        color: #1F2937;
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        font-weight: 700;
        margin-bottom: 40px;
    }
    .earning-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .step-item {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .step-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    .step-number {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: #F26A00;
        color: #FFFFFF;
        font-size: 1.2rem;
        font-weight: 600;
        line-height: 40px;
        border-radius: 50%;
        margin-bottom: 15px;
    }
    .step-item h4 {
        color: #551A8A;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .step-item p {
        color: #4B5563;
        font-size: 1rem;
        line-height: 1.5;
    }
    .earning-note {
        color: #6B7280;
        font-size: 0.95rem;
        font-style: italic;
        margin-top: 30px;
    }

    /* CTA Container */
    .about-cta-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-top: 60px;
    }
    .about-referral-card, .about-partnership-card {
        position: relative;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .about-referral-card {
        background: linear-gradient(135deg, #FEEBC8 0%, #FFF7ED 100%);
    }
    .about-partnership-card {
        background: linear-gradient(135deg, #551A8A 0%, #7C3AED 100%);
    }
    .about-referral-card:hover, .about-partnership-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .cta-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 70px;
        height: 70px;
        opacity: 0.2;
        transition: opacity 0.3s ease;
    }
    .about-referral-card:hover .cta-icon, .about-partnership-card:hover .cta-icon {
        opacity: 0.4;
    }
    .about-referral-card h3 {
        color: #F26A00;
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 700;
        margin-bottom: 15px;
    }
    .about-partnership-card h3 {
        color: #FEEBC8;
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 700;
        margin-bottom: 15px;
    }
    .about-referral-card p {
        color: #1F2937;
        font-size: clamp(0.95rem, 1.5vw, 1.15rem);
        line-height: 1.7;
        margin-bottom: 20px;
    }
    .about-partnership-card p {
        color: #E5E7EB;
        font-size: clamp(0.95rem, 1.5vw, 1.15rem);
        line-height: 1.7;
        margin-bottom: 20px;
    }
    .about-referral-card p strong {
        color: #F26A00;
        font-weight: 600;
    }
    .cta-btn {
        display: inline-block;
        padding: 12px 30px;
        border-radius: 30px;
        font-size: 1.1rem;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
    }
    .referral-btn {
        background: #F26A00;
        color: #FFFFFF;
    }
    .partnership-btn {
        background: #FEEBC8;
        color: #551A8A;
    }
    .referral-btn:hover {
        background: #E55A00;
        transform: scale(1.05);
    }
    .partnership-btn:hover {
        background: #FBBF24;
        transform: scale(1.05);
    }

    /* Animations */
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .about-content, .about-grid, .about-cta-container {
            grid-template-columns: 1fr;
        }
        .about-visual {
            margin-top: 30px;
        }
        .earning-steps {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .about-us {
            padding: 60px 0;
        }
        .about-header h2 {
            font-size: 2.5rem;
        }
        .about-content, .about-mission, .about-benefits, .about-earning {
            padding: 25px;
        }
        .visual-wrapper {
            max-width: 300px;
        }
        .step-item {
            padding: 20px;
        }
        .about-cta-container {
            gap: 20px;
        }
    }
    @media (max-width: 576px) {
        .about-header h2 {
            font-size: 2rem;
        }
        .about-header .subtitle {
            font-size: 1rem;
        }
        .about-text h3, .about-earning h3 {
            font-size: 1.75rem;
        }
        .about-text p, .step-item p, .about-cta-container p {
            font-size: 1rem;
        }
        .visual-wrapper {
            max-width: 250px;
        }
        .about-image {
            border-width: 2px;
        }
        .cta-btn {
            padding: 10px 25px;
            font-size: 1rem;
        }
        .cta-icon {
            width: 50px;
            height: 50px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Fade-in effect on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        fadeElements.forEach(el => observer.observe(el));
    });
</script>
@endsection