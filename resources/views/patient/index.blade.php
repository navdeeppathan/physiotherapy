@extends('layouts.app')

@section('title', 'PhysioPii — Best Physiotherapist in Mumbai | Home & Clinic Care')
@section('meta_description', 'Book verified physiotherapists in Mumbai for home visits & clinic care. Expert treatment for back pain, knee rehab, stroke, and sports injuries.')
@section('meta_keywords', 'physiotherapist in Mumbai, physiotherapy at home in Mumbai, home visit physiotherapist Mumbai, best physiotherapist Mumbai, female physiotherapist for home visit Mumbai, back pain physiotherapy Mumbai, knee pain physiotherapy Mumbai, stroke rehabilitation at home Mumbai, sports injury rehab Mumbai, Andheri, Bandra, Powai, Dadar, Thane, Navi Mumbai')
@section('canonical', url('/'))
@section('og_type', 'website')
@section('og_title', 'PhysioPii — Best Physiotherapist in Mumbai | Home & Clinic Care')
@section('og_description', 'Book verified physiotherapists in Mumbai for home visits, in-clinic, and online sessions. Personalized care for pain relief and recovery.')

@section('extra_json_ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "{{ url('/') }}#webpage",
      "url": "{{ url('/') }}",
      "name": "PhysioPii — Best Physiotherapist in Mumbai | Home & Clinic Care",
      "description": "Book verified physiotherapists in Mumbai for home visits and clinic appointments across Bandra, Andheri, Powai, Dadar, Worli, Thane, and Navi Mumbai.",
      "keywords": "physiotherapist in Mumbai, physiotherapy at home Mumbai, home visit physiotherapist Mumbai, best physiotherapist near me, female physiotherapist Mumbai, back pain physiotherapy Mumbai, knee pain physiotherapy Mumbai, stroke rehabilitation at home Mumbai, sports injury physio Mumbai",
      "about": [
        {
          "@type": "MedicalSpecialty",
          "name": "Physiotherapy"
        },
        {
          "@type": "MedicalCondition",
          "name": "Back Pain"
        },
        {
          "@type": "MedicalCondition",
          "name": "Knee Osteoarthritis"
        },
        {
          "@type": "MedicalCondition",
          "name": "Sports Injuries"
        },
        {
          "@type": "MedicalCondition",
          "name": "Stroke Rehabilitation"
        }
      ],
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "{{ asset('assets/img/og-preview.png') }}"
      }
    },
    {
      "@type": "FAQPage",
      "@id": "{{ url('/') }}#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What should I expect during my first session?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your physiotherapist will conduct a comprehensive clinical assessment of your movement, posture, pain triggers, and medical history. Together, you will design a personalized recovery roadmap and begin initial treatment or gentle corrective exercises."
          }
        },
        {
          "@type": "Question",
          "name": "Do I need a doctor's referral to book?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No referral is needed! You can self-refer and schedule an appointment directly with any licensed physiotherapist on our platform."
          }
        },
        {
          "@type": "Question",
          "name": "How do home visit appointments work?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your physiotherapist will travel directly to your home with all required therapeutic equipment. All you need is a comfortable, well-lit space where you can comfortably move and sit or lie down."
          }
        },
        {
          "@type": "Question",
          "name": "Can I reschedule or cancel my appointment?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. You can easily reschedule or cancel your session with full flexibility up to 24 hours prior to the scheduled appointment without any penalty."
          }
        },
        {
          "@type": "Question",
          "name": "Is physiotherapy covered by insurance?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Most private health insurance providers and medical reimbursement policies cover consultations and physical therapy provided by registered practitioners. An itemized invoice is provided instantly after each session."
          }
        },
        {
          "@type": "Question",
          "name": "Which areas in Mumbai do your physiotherapists cover for home visits?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "PhysioPii provides verified home visit and in-clinic physiotherapists across Mumbai including South Mumbai, Dadar, Worli, Bandra, Juhu, Andheri, Powai, Goregaon, Malad, Borivali, Chembur, Thane, and Navi Mumbai."
          }
        }
      ]
    },
    {
      "@type": "BreadcrumbList",
      "@id": "{{ url('/') }}#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ url('/') }}"
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')

<style>
/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   THEME PALETTE & CSS VARIABLES
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
:root {
    --brand-teal:       #0c6978;
    --brand-teal-hover: #08535f;
    --brand-teal-light: #e8f4f5;
    --brand-teal-soft:  #f0f8f8;
    --brand-mint-badge: #d8f0f0;
    --brand-dark-teal:  #0a3d46;
    --brand-forest-dark:#082d33;
    --brand-slate-deep: #09282e;
    
    --text-primary:     #09282e;
    --text-secondary:   #475569;
    --text-muted:       #64748b;
    --text-subtle:      #94a3b8;
    
    --card-border:      #e2ebec;
    --card-border-subtle:#edf2f4;
    --card-bg:          #ffffff;
    --page-bg:          #ffffff;
    --input-border:     #d7e6e8;
    
    --gold-star:        #f59e0b;
    --accent-emerald:   #10b981;
    
    --radius-sm:        8px;
    --radius-md:        12px;
    --radius-lg:        18px;
    --radius-xl:        24px;
    --radius-2xl:       32px;
    
    --shadow-subtle:    0 4px 18px rgba(9, 40, 46, 0.04);
    --shadow-card:      0 8px 30px rgba(9, 40, 46, 0.06);
    --shadow-elevated:  0 18px 45px rgba(12, 105, 120, 0.12);
    --shadow-floating:  0 20px 50px rgba(9, 40, 46, 0.14);
}

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body, input, button, select, textarea, .kn-main-wrapper, h1, h2, h3, h4, h5, h6, p, a, span {
    font-family: 'Newsreader', Georgia, serif !important;
}

body {
    font-family: 'Newsreader', Georgia, serif;
    color: var(--text-primary);
    background-color: var(--page-bg);
    line-height: 1.55;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
}

a {
    text-decoration: none;
    color: inherit;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Container */
.kn-container {
    width: 100%;
    max-width: 1260px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 24px;
    padding-right: 24px;
}

/* Badge / Pills */
.kn-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--brand-teal);
    margin-bottom: 12px;
}
.kn-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--brand-teal);
    display: inline-block;
}

.kn-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--brand-mint-badge);
    color: var(--brand-teal);
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

/* Typography Headings */
.kn-section-header {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 52px;
}
.kn-section-title {
    font-size: clamp(28px, 3.2vw, 38px);
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.22;
    letter-spacing: -0.03em;
    margin-bottom: 12px;
}
.kn-section-subtitle {
    font-size: 15.5px;
    color: var(--text-secondary);
    line-height: 1.6;
}

/* Buttons */
.kn-btn-primary {
    background: var(--brand-teal);
    color: #ffffff !important;
    padding: 13px 26px;
    border-radius: 10px;
    font-size: 14.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 1.5px solid var(--brand-teal);
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(12, 105, 120, 0.22);
    transition: all 0.22s ease;
}
.kn-btn-primary:hover {
    background: var(--brand-teal-hover);
    border-color: var(--brand-teal-hover);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(12, 105, 120, 0.32);
}

.kn-btn-secondary {
    background: #ffffff;
    color: var(--text-primary) !important;
    padding: 13px 24px;
    border-radius: 10px;
    font-size: 14.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1.5px solid var(--card-border);
    cursor: pointer;
    box-shadow: var(--shadow-subtle);
    transition: all 0.22s ease;
}
.kn-btn-secondary:hover {
    background: var(--brand-teal-soft);
    border-color: var(--brand-teal);
    color: var(--brand-teal) !important;
    transform: translateY(-2px);
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   1. NAVBAR
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-navbar-wrapper {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #ffffff;
    border-bottom: 1px solid #edf2f5;
    transition: box-shadow 0.25s ease;
}
.kn-navbar-wrapper.scrolled {
    box-shadow: 0 4px 24px rgba(9, 40, 46, 0.08);
}
.kn-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 74px;
}
.kn-brand-link {
    display: flex;
    align-items: center;
    text-decoration: none;
}
.kn-brand-logo-img {
    height: 48px;
    width: auto;
    max-width: 190px;
    object-fit: contain;
    display: block;
    transition: transform 0.2s ease;
}
.kn-brand-link:hover .kn-brand-logo-img {
    transform: scale(1.02);
}

.kn-nav-menu {
    display: flex;
    align-items: center;
    gap: 32px;
    list-style: none;
}
.kn-nav-item a {
    font-size: 14.5px;
    font-weight: 600;
    color: #334155;
    position: relative;
    padding: 6px 0;
}
.kn-nav-item a:hover,
.kn-nav-item a.active {
    color: var(--brand-teal);
}
.kn-nav-item a.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2.5px;
    background: var(--brand-teal);
    border-radius: 2px;
}

.kn-nav-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}
.kn-login-link {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-primary);
    padding: 6px 10px;
}
.kn-login-link:hover {
    color: var(--brand-teal);
}
.kn-btn-nav-book {
    background: var(--brand-teal);
    color: #ffffff !important;
    padding: 10px 22px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 4px 14px rgba(12, 105, 120, 0.2);
}
.kn-btn-nav-book:hover {
    background: var(--brand-teal-hover);
    transform: translateY(-1px);
}

.kn-mobile-toggle {
    display: none;
    background: transparent;
    border: none;
    color: var(--text-primary);
    font-size: 22px;
    cursor: pointer;
    padding: 6px;
}

/* Mobile Drawer */
.kn-mobile-drawer {
    display: none;
    position: fixed;
    top: 74px;
    left: 0;
    right: 0;
    bottom: 0;
    background: #ffffff;
    z-index: 999;
    padding: 24px;
    border-top: 1px solid #eef2f5;
    overflow-y: auto;
}
.kn-mobile-drawer.open {
    display: block;
}
.kn-mobile-menu-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-bottom: 28px;
}
.kn-mobile-menu-list a {
    font-size: 17px;
    font-weight: 700;
    color: var(--text-primary);
    display: block;
    padding: 8px 0;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   2. FULL PAGE HERO SLIDER (DYNAMIC BANNER CAROUSEL)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-hero-wrapper {
    background: #081e24;
    position: relative;
    overflow: hidden;
    width: 100%;
}

.kn-hero-carousel-container {
    position: relative;
    width: 100%;
    min-height: 520px;
    height: 560px;
}

.kn-hero-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.7s cubic-bezier(0.4, 0, 0.2, 1), transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
    transform: scale(1.02);
    display: flex;
    align-items: center;
    z-index: 1;
}

.kn-hero-slide.active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    z-index: 2;
}

/* Background Image Layer & Overlay */
.kn-hero-bg-layer {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.kn-hero-bg-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 7s cubic-bezier(0.25, 1, 0.5, 1);
    display: block;
}

.kn-hero-slide.active .kn-hero-bg-img {
    transform: scale(1.05);
}

.kn-hero-bg-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(8, 28, 36, 0.94) 0%, rgba(8, 28, 36, 0.84) 42%, rgba(8, 28, 36, 0.40) 75%, rgba(8, 28, 36, 0.18) 100%);
    z-index: 2;
}

/* Slide Content Container */
.kn-hero-inner-container {
    position: relative;
    z-index: 3;
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
}

.kn-hero-content-wrap {
    max-width: 680px;
    padding: 40px 0 50px;
    animation: heroContentFadeIn 0.8s ease forwards;
}

@keyframes heroContentFadeIn {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Time / Badge */
.kn-hero-time-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(20, 184, 166, 0.20);
    border: 1px solid rgba(20, 184, 166, 0.50);
    backdrop-filter: blur(8px);
    color: #5eead4;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.04em;
    margin-bottom: 20px;
}

.kn-hero-time-badge i {
    font-size: 13px;
    color: #2dd4bf;
}

.kn-time-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2dd4bf;
    box-shadow: 0 0 10px #2dd4bf;
}

/* Hero Typography */
.kn-hero-heading {
    font-size: clamp(34px, 4.4vw, 56px);
    font-weight: 700;
    color: #ffffff;
    line-height: 1.14;
    letter-spacing: -0.03em;
    margin-bottom: 18px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
    font-family: 'Newsreader', Georgia, serif;
}

.kn-hero-desc {
    font-size: 16.5px;
    color: #e2f1f0;
    line-height: 1.62;
    margin-bottom: 28px;
    max-width: 580px;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
}

.kn-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}

.kn-btn-white-glass {
    background: rgba(255, 255, 255, 0.14) !important;
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.35) !important;
    backdrop-filter: blur(8px);
}

.kn-btn-white-glass:hover {
    background: #ffffff !important;
    color: #0b1a20 !important;
    border-color: #ffffff !important;
}

.kn-hero-guarantee {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #a7f3d0;
}

.kn-hero-guarantee i {
    font-size: 14px;
    color: #2dd4bf;
}

/* Side Floating Arrows */
.kn-hero-nav-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: rgba(8, 28, 36, 0.55);
    border: 1.5px solid rgba(255, 255, 255, 0.25);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 5;
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
    font-size: 15px;
}

.kn-hero-nav-arrow:hover {
    background: var(--brand-teal);
    border-color: var(--brand-teal);
    color: #ffffff;
    transform: translateY(-50%) scale(1.08);
    box-shadow: 0 4px 20px rgba(20, 184, 166, 0.4);
}

.kn-hero-nav-arrow.prev { left: 24px; }
.kn-hero-nav-arrow.next { right: 24px; }

/* Hero Bottom Navigation Bar */
.kn-hero-controls-bar {
    position: absolute;
    bottom: 48px;
    left: 0;
    right: 0;
    z-index: 5;
    pointer-events: none;
}

.kn-hero-controls-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    pointer-events: auto;
}

.kn-carousel-progress {
    display: flex;
    align-items: center;
    gap: 12px;
}

.kn-dots-track {
    display: flex;
    align-items: center;
    gap: 8px;
}

.kn-dot-btn {
    height: 8px;
    width: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.35);
    border: none;
    cursor: pointer;
    padding: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.kn-dot-btn.active {
    width: 28px;
    border-radius: 8px;
    background: #2dd4bf;
    box-shadow: 0 0 10px rgba(45, 212, 191, 0.6);
}

.kn-counter-text {
    font-size: 13px;
    font-weight: 800;
    color: #e2f1f0;
    letter-spacing: 0.06em;
}

.kn-carousel-arrows {
    display: flex;
    align-items: center;
    gap: 10px;
}

.kn-arrow-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(8, 28, 36, 0.6);
    border: 1.5px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    backdrop-filter: blur(6px);
    transition: all 0.2s ease;
}

.kn-arrow-btn:hover {
    background: var(--brand-teal);
    border-color: var(--brand-teal);
    color: #ffffff;
    transform: translateY(-1px);
}


/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   3. FLOATING SEARCH CARD & STATS ROW
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-search-outer {
    position: relative;
    margin-top: -30px;
    z-index: 10;
}
.kn-search-card {
    background: #ffffff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--card-border);
    box-shadow: var(--shadow-floating);
    padding: 24px 28px 22px;
}
.kn-search-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.kn-search-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--text-primary);
}
.kn-search-tag {
    font-size: 13px;
    font-weight: 700;
    color: var(--brand-teal);
    background: var(--brand-teal-light);
    padding: 4px 12px;
    border-radius: 50px;
}

.kn-search-form {
    display: grid;
    grid-template-columns: 1.2fr 1.2fr 1.1fr 1fr auto;
    gap: 14px;
    align-items: flex-end;
}
.kn-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.kn-form-label {
    font-size: 12px;
    font-weight: 800;
    color: var(--text-primary);
    letter-spacing: 0.02em;
}
.kn-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
    background: #f8fafb;
    border: 1.5px solid var(--input-border);
    border-radius: 10px;
    padding: 10px 14px;
    transition: border-color 0.2s, background 0.2s;
}
.kn-input-wrap:focus-within {
    border-color: var(--brand-teal);
    background: #ffffff;
}
.kn-input-wrap i {
    color: #94a3b8;
    font-size: 14px;
    margin-right: 10px;
    flex-shrink: 0;
}
.kn-input-wrap input,
.kn-input-wrap select {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-primary);
    font-family: inherit;
}
.kn-input-wrap select {
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
}
.kn-input-wrap input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}
.kn-btn-search {
    background: var(--brand-teal);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    height: 44px;
    padding: 0 28px;
    font-size: 14.5px;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(12, 105, 120, 0.25);
}
.kn-btn-search:hover {
    background: var(--brand-teal-hover);
    transform: translateY(-1px);
}

/* Stats Counter Row */
.kn-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    padding: 48px 0 60px;
    text-align: center;
}
.kn-stat-item {
    border-right: 1px solid #edf2f5;
    padding: 0 16px;
}
.kn-stat-item:last-child {
    border-right: none;
}
.kn-stat-number {
    font-size: clamp(30px, 3.5vw, 42px);
    font-weight: 700;
    color: var(--brand-teal);
    line-height: 1.1;
    margin-bottom: 6px;
    letter-spacing: -0.03em;
}
.kn-stat-label {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-secondary);
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   4. SPECIALITIES SECTION ("The right expertise...")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-specialities-section {
    padding: 30px 0 80px;
    background: #ffffff;
}
.kn-spec-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.kn-spec-card {
    background: #ffffff;
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-lg);
    padding: 24px 22px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}
.kn-spec-card:hover {
    border-color: var(--brand-teal);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(12, 105, 120, 0.08);
}
.kn-spec-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--brand-teal-light);
    color: var(--brand-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 18px;
    transition: all 0.2s ease;
}
.kn-spec-card:hover .kn-spec-icon-box {
    background: var(--brand-teal);
    color: #ffffff;
}
.kn-spec-card.active-filter {
    border-color: var(--brand-teal);
    background: var(--brand-teal-soft);
    box-shadow: 0 10px 28px rgba(12, 105, 120, 0.12);
}
.kn-spec-card.active-filter .kn-spec-icon-box {
    background: var(--brand-teal);
    color: #ffffff;
}
.kn-spec-uploaded-icon {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 4px;
    transition: filter 0.2s ease, transform 0.2s ease;
}
.kn-spec-card:hover .kn-spec-uploaded-icon,
.kn-spec-card.active-filter .kn-spec-uploaded-icon {
    filter: brightness(0) invert(1);
    transform: scale(1.08);
}
.kn-spec-title {
    font-size: 17px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 6px;
}
.kn-spec-desc {
    font-size: 13px;
    color: var(--text-secondary);
    line-height: 1.5;
}
.kn-active-filter-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--brand-teal-light);
    color: var(--brand-teal);
    border: 1px solid var(--brand-teal);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}
.kn-active-filter-clear {
    cursor: pointer;
    color: var(--brand-teal);
    font-weight: 800;
    margin-left: 6px;
    padding: 2px 6px;
    border-radius: 4px;
    transition: background 0.15s, color 0.15s;
}
.kn-active-filter-clear:hover {
    background: #e74c3c;
    color: #ffffff;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   5. FEATURED DOCTORS ("Meet your recovery partners")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-doctors-section {
    padding: 80px 0;
    background: #fbfdfd;
    border-top: 1px solid #f0f5f6;
    border-bottom: 1px solid #f0f5f6;
}
.kn-section-header-flex {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 40px;
}
.kn-view-all-link {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--brand-teal);
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding-bottom: 6px;
}
.kn-view-all-link:hover {
    color: var(--brand-teal-hover);
    transform: translateX(3px);
}

.kn-doctors-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}
.kn-doctor-card {
    background: #ffffff;
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-subtle);
    display: flex;
    flex-direction: column;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}
.kn-doctor-card:hover {
    border-color: #bcdadc;
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(9, 40, 46, 0.1);
}

.kn-doctor-media {
    position: relative;
    height: 250px;
    background: #e2e8f0;
    overflow: hidden;
}
.kn-doctor-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    transition: transform 0.8s ease;
}
.kn-doctor-card:hover .kn-doctor-media img {
    transform: scale(1.04);
}
.kn-doctor-rating-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(8px);
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 800;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
}
.kn-doctor-rating-badge i {
    color: var(--gold-star);
    font-size: 11px;
}

.kn-doctor-body {
    padding: 22px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.kn-doctor-name {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 4px;
}
.kn-doctor-exp {
    font-size: 13px;
    color: var(--text-secondary);
    margin-bottom: 14px;
    font-weight: 500;
}
.kn-doctor-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 14px;
}
.kn-doctor-pill {
    background: var(--brand-teal-light);
    color: var(--brand-teal);
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
}
.kn-doctor-availabilities {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
}
.kn-doctor-availabilities span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.kn-doctor-availabilities i {
    color: var(--brand-teal);
    font-size: 12px;
}
.kn-doctor-location {
    font-size: 12.5px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 18px;
}

.kn-doctor-divider {
    height: 1px;
    background: #edf2f5;
    margin-top: auto;
    margin-bottom: 16px;
}

.kn-doctor-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.kn-doctor-fee-box {
    display: flex;
    flex-direction: column;
}
.kn-doctor-fee-amount {
    font-size: 19px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.1;
}
.kn-doctor-fee-period {
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
}
.kn-doctor-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.kn-btn-doc-profile {
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    background: #ffffff;
    color: var(--text-primary) !important;
    border: 1.5px solid #cbd5e1;
    transition: all 0.2s;
}
.kn-btn-doc-profile:hover {
    border-color: var(--brand-teal);
    color: var(--brand-teal) !important;
}
.kn-btn-doc-book {
    padding: 9px 16px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 800;
    background: var(--brand-teal);
    color: #ffffff !important;
    border: 1.5px solid var(--brand-teal);
    transition: all 0.2s;
}
.kn-btn-doc-book:hover {
    background: var(--brand-teal-hover);
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   6. VALUE PROPOSITION ("Expert care, without the extra steps")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-values-section {
    padding: 90px 0;
    background: #ffffff;
}
.kn-values-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.kn-value-card {
    background: #ffffff;
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-lg);
    padding: 30px 26px;
    transition: all 0.25s ease;
}
.kn-value-card:hover {
    border-color: var(--brand-teal);
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(12, 105, 120, 0.08);
}
.kn-value-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--brand-teal-light);
    color: var(--brand-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 20px;
}
.kn-value-title {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.kn-value-desc {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.6;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   7. HOW IT WORKS ("Your appointment, in four easy steps")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-steps-section {
    padding: 85px 0 95px;
    background: #eef6f5;
}
.kn-steps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
    position: relative;
}
.kn-step-card {
    background: transparent;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.kn-step-icon-wrap {
    position: relative;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #bce2e5;
    color: var(--brand-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 22px;
    box-shadow: 0 6px 18px rgba(12, 105, 120, 0.1);
}
.kn-step-number-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--brand-teal);
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
}
.kn-step-title {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.kn-step-desc {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.58;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   8. SPLIT FEATURE ("Because moving well changes everything")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-split-section {
    padding: 90px 0;
    background: #ffffff;
}
.kn-split-grid {
    display: grid;
    grid-template-columns: 1fr 1.05fr;
    gap: 60px;
    align-items: center;
}
.kn-split-visual {
    position: relative;
}
.kn-split-img-box {
    border-radius: var(--radius-2xl);
    overflow: hidden;
    height: 460px;
    box-shadow: var(--shadow-elevated);
}
.kn-split-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.kn-split-badge-card {
    position: absolute;
    bottom: 22px;
    left: 22px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-md);
    padding: 14px 20px;
    box-shadow: var(--shadow-card);
    display: flex;
    align-items: center;
    gap: 14px;
    border: 1px solid rgba(255, 255, 255, 0.6);
}
.kn-split-badge-card i {
    font-size: 26px;
    color: var(--gold-star);
}
.kn-split-badge-card .kn-split-badge-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
}
.kn-split-badge-card p {
    font-size: 12px;
    color: var(--text-muted);
    margin: 0;
}

.kn-split-content {
    padding-left: 10px;
}
.kn-split-title {
    font-size: clamp(28px, 3.2vw, 40px);
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
    letter-spacing: -0.03em;
    margin-bottom: 16px;
}
.kn-split-desc {
    font-size: 15.5px;
    color: var(--text-secondary);
    line-height: 1.65;
    margin-bottom: 24px;
}
.kn-split-bullets {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 32px;
}
.kn-split-bullet-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14.5px;
    font-weight: 600;
    color: var(--text-primary);
}
.kn-split-bullet-item i {
    color: var(--brand-teal);
    font-size: 17px;
    margin-top: 2px;
    flex-shrink: 0;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   9. PRACTITIONER BANNER (Dark Teal Container)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-banner-wrap {
    padding: 30px 0 90px;
}
.kn-practitioner-box {
    background: #08353d;
    border-radius: var(--radius-2xl);
    padding: 56px 60px;
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 40px;
    align-items: center;
    color: #ffffff;
    box-shadow: var(--shadow-floating);
    position: relative;
    overflow: hidden;
}
.kn-banner-eyebrow {
    color: #5ce1e6;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.kn-banner-title {
    font-size: clamp(26px, 2.9vw, 36px);
    font-weight: 800;
    line-height: 1.22;
    margin-bottom: 16px;
    letter-spacing: -0.03em;
}
.kn-banner-desc {
    font-size: 15px;
    color: #cfdfe2;
    line-height: 1.65;
    margin-bottom: 28px;
    max-width: 520px;
}
.kn-btn-white {
    background: #ffffff;
    color: #08353d !important;
    padding: 13px 26px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
}
.kn-btn-white:hover {
    background: #eef8f8;
    transform: translateY(-2px);
}
.kn-banner-img-box {
    border-radius: var(--radius-lg);
    overflow: hidden;
    height: 290px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}
.kn-banner-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   10. TESTIMONIALS SECTION ("Life feels better...")
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-testimonials-section {
    padding: 85px 0 95px;
    background: #fbfdfd;
    border-top: 1px solid #f0f5f6;
    border-bottom: 1px solid #f0f5f6;
}
.kn-overall-rating-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--brand-teal-light);
    color: var(--brand-teal);
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 800;
    margin-top: 12px;
}
.kn-overall-rating-badge i {
    color: var(--gold-star);
}

.kn-reviews-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-top: 40px;
}
.kn-review-card {
    background: #ffffff;
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-lg);
    padding: 30px 26px;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-subtle);
    transition: all 0.24s ease;
}
.kn-review-card:hover {
    border-color: var(--brand-teal);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(12, 105, 120, 0.08);
}
.kn-review-stars {
    display: flex;
    gap: 4px;
    color: var(--gold-star);
    font-size: 14px;
    margin-bottom: 16px;
}
.kn-review-quote {
    font-size: 14.5px;
    color: var(--text-primary);
    line-height: 1.62;
    margin-bottom: 24px;
    flex: 1;
}
.kn-reviewer-row {
    display: flex;
    align-items: center;
    gap: 12px;
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
}
.kn-reviewer-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    background: #e2e8f0;
}
.kn-reviewer-info h3 {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
}
.kn-reviewer-info p {
    font-size: 12px;
    color: var(--brand-teal);
    font-weight: 600;
    margin: 0;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   11. FAQ ACCORDION + SUPPORT CARD
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-faq-section {
    padding: 90px 0;
    background: #ffffff;
}
.kn-faq-layout {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 60px;
    align-items: flex-start;
}
.kn-support-box {
    background: #eef6f5;
    border-radius: var(--radius-lg);
    padding: 30px;
    margin-top: 32px;
    border: 1px solid #dceceb;
}
.kn-support-box-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: var(--brand-teal);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    margin-bottom: 16px;
}
.kn-support-box h3 {
    font-size: 17px;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 8px;
}
.kn-support-box p {
    font-size: 13.5px;
    color: var(--text-secondary);
    line-height: 1.55;
    margin-bottom: 18px;
}

/* Accordion */
.kn-accordion {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.kn-faq-item {
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: border-color 0.2s;
}
.kn-faq-item.active {
    border-color: var(--brand-teal);
}
.kn-faq-trigger {
    width: 100%;
    padding: 20px 22px;
    background: #ffffff;
    border: none;
    outline: none;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
    transition: color 0.2s;
}
.kn-faq-trigger:hover {
    color: var(--brand-teal);
}
.kn-faq-icon {
    font-size: 14px;
    color: var(--brand-teal);
    transition: transform 0.25s ease;
    flex-shrink: 0;
}
.kn-faq-item.active .kn-faq-icon {
    transform: rotate(45deg);
}
.kn-faq-panel {
    display: none;
    padding: 0 22px 20px;
    font-size: 14.5px;
    color: var(--text-secondary);
    line-height: 1.62;
    background: #ffffff;
}
.kn-faq-item.active .kn-faq-panel {
    display: block;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   12. HEALTH ARTICLES / BLOG SECTION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-articles-section {
    padding: 85px 0 95px;
    background: #fbfdfd;
    border-top: 1px solid #f0f5f6;
}
.kn-articles-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.kn-article-card {
    background: #ffffff;
    border: 1.5px solid var(--card-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.25s ease;
}
.kn-article-card:hover {
    border-color: var(--brand-teal);
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(12, 105, 120, 0.08);
}
.kn-article-img {
    height: 180px;
    background: #e2e8f0;
    overflow: hidden;
}
.kn-article-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
}
.kn-article-card:hover .kn-article-img img {
    transform: scale(1.05);
}
.kn-article-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.kn-article-tag {
    font-size: 12px;
    font-weight: 700;
    color: var(--brand-teal);
    margin-bottom: 8px;
}
.kn-article-title {
    font-size: 15.5px;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.35;
    margin-bottom: 16px;
    flex: 1;
}
.kn-article-link {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--brand-teal);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: auto;
}
.kn-article-card:hover .kn-article-link {
    transform: translateX(3px);
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   13. PRE-FOOTER CTA SECTION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-prefooter-cta-wrap {
    padding: 30px 0 90px;
    background: #ffffff;
}
.kn-prefooter-cta {
    background: #eef6f5;
    border-radius: var(--radius-2xl);
    padding: 56px 30px;
    text-align: center;
    border: 1px solid #dceceb;
}
.kn-cta-top-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #ffffff;
    color: var(--brand-teal);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 4px 14px rgba(12, 105, 120, 0.12);
    margin-bottom: 18px;
}
.kn-cta-title {
    font-size: clamp(28px, 3.4vw, 42px);
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 12px;
    letter-spacing: -0.03em;
}
.kn-cta-subtitle {
    font-size: 16px;
    color: var(--text-secondary);
    max-width: 580px;
    margin: 0 auto 28px;
}
.kn-cta-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.kn-cta-note {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   14. MODERN DARK FOOTER
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
.kn-footer {
    background: var(--brand-slate-deep);
    color: #e2e8f0;
    padding: 70px 0 35px;
    font-size: 14px;
}
.kn-footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr 1.2fr;
    gap: 40px;
    margin-bottom: 50px;
}
.kn-footer-brand-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 24px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 16px;
}
.kn-footer-brand-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #0c6978;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}
.kn-footer-desc {
    color: #94a3b8;
    line-height: 1.65;
    font-size: 13.5px;
    max-width: 320px;
}

.kn-footer-col h3 {
    font-size: 15px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 18px;
    letter-spacing: 0.02em;
}
.kn-footer-links {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 11px;
}
.kn-footer-links a {
    color: #94a3b8;
    font-size: 13.5px;
}
.kn-footer-links a:hover {
    color: #5ce1e6;
    transform: translateX(2px);
}

.kn-footer-contact-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #94a3b8;
    font-size: 13.5px;
    margin-bottom: 12px;
}
.kn-footer-contact-item i {
    color: #5ce1e6;
    margin-top: 3px;
}

.kn-footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding-top: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 13px;
    color: #64748b;
}
.kn-footer-legal-links {
    display: flex;
    align-items: center;
    gap: 20px;
}
.kn-footer-legal-links a {
    color: #64748b;
}
.kn-footer-legal-links a:hover {
    color: #cbd5e1;
}

/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
   RESPONSIVE MEDIA QUERIES (Pixel-Perfect Matching)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
@media (max-width: 1024px) {
    .kn-nav-menu {
        display: none;
    }
    .kn-mobile-toggle {
        display: block;
    }
    .kn-hero-carousel-container {
        height: auto;
        min-height: 500px;
    }
    .kn-hero-bg-overlay {
        background: linear-gradient(180deg, rgba(8, 28, 36, 0.85) 0%, rgba(8, 28, 36, 0.94) 100%);
    }
    .kn-hero-content-wrap {
        padding: 35px 0 65px;
    }
    .kn-hero-nav-arrow {
        display: none;
    }
    .kn-search-form {
        grid-template-columns: 1fr 1fr;
    }
    .kn-search-form .kn-btn-search {
        grid-column: span 2;
    }
    .kn-spec-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .kn-doctors-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .kn-values-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .kn-steps-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .kn-split-grid {
        grid-template-columns: 1fr;
    }
    .kn-practitioner-box {
        grid-template-columns: 1fr;
        padding: 40px 30px;
    }
    .kn-reviews-grid {
        grid-template-columns: 1fr;
    }
    .kn-faq-layout {
        grid-template-columns: 1fr;
    }
    .kn-articles-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .kn-footer-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .kn-container {
        padding-left: 16px;
        padding-right: 16px;
    }
    .kn-hero-heading {
        font-size: 32px;
    }
    .kn-hero-image-box {
        height: 320px;
    }
    .kn-hero-stats-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .kn-hero-stats-right {
        border-left: none;
        padding-left: 0;
        text-align: left;
    }
    .kn-search-card {
        padding: 18px 16px;
    }
    .kn-search-form {
        grid-template-columns: 1fr;
    }
    .kn-search-form .kn-btn-search {
        grid-column: span 1;
    }
    .kn-stats-row {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .kn-stat-item:nth-child(2) {
        border-right: none;
    }
    .kn-spec-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .kn-spec-card {
        padding: 16px;
    }
    .kn-doctors-grid {
        grid-template-columns: 1fr;
    }
    .kn-values-grid {
        grid-template-columns: 1fr;
    }
    .kn-steps-grid {
        grid-template-columns: 1fr;
    }
    .kn-articles-grid {
        grid-template-columns: 1fr;
    }
    .kn-footer-grid {
        grid-template-columns: 1fr;
    }
    .kn-footer-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* ── Mobile App Polish & Overlap Fixes (<= 768px) ── */
@media (max-width: 768px) {
    body {
        padding-bottom: calc(70px + env(safe-area-inset-bottom));
    }
    .kn-navbar-wrapper {
        padding: 10px 0 !important;
    }
    .kn-brand-logo-img {
        height: 36px !important;
        max-width: 145px !important;
        object-fit: contain;
    }
    .kn-nav-actions {
        gap: 10px !important;
    }
    .kn-login-link {
        font-size: 13px !important;
        white-space: nowrap;
        padding: 6px 12px !important;
        border: 1px solid #CBD5E1;
        border-radius: 50px;
    }
    .kn-btn-nav-book {
        display: none !important;
    }
    .kn-mobile-toggle {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #F1F5F9;
        color: #0B3559;
        border: none;
    }
    .kn-hero-slide {
        padding-top: 34px !important;
        padding-bottom: 84px !important;
    }
    .kn-hero-controls-bar {
        bottom: 22px !important;
    }
    .kn-search-outer {
        margin-top: -14px !important;
    }
    .kn-search-header-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
    }
    .kn-search-tag {
        white-space: nowrap;
        font-size: 11.5px !important;
    }
}

.pt-app-bottom-nav {
    display: none;
}
@media (max-width: 768px) {
    .pt-app-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1050;
        background: #ffffff;
        border-top: 1px solid #E2E8F0;
        box-shadow: 0 -4px 20px rgba(11, 53, 89, 0.08);
        padding: 6px 8px calc(8px + env(safe-area-inset-bottom));
        display: grid;
        grid-template-columns: repeat(4, 1fr);
    }
    .pt-app-bnav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        text-decoration: none;
        color: #64748B;
        font-size: 10.5px;
        font-weight: 600;
        padding: 4px 0;
    }
    .pt-app-bnav-item.active,
    .pt-app-bnav-item:hover {
        color: #0B3559;
        font-weight: 700;
    }
    .pt-app-bnav-item.active i {
        color: #0D9488;
    }
}
</style>

<div class="kn-main-wrapper">

    {{-- ══════════════════════════════════════════════════
         1. TOP STICKY NAVBAR
    ══════════════════════════════════════════════════ --}}
    <header class="kn-navbar-wrapper" id="navbar">
        <div class="kn-container">
            <div class="kn-nav-inner">
                
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="kn-brand-link" aria-label="PhysioPii Home">
                    <img src="{{ asset('logo-sm.png') }}" alt="PhysioPii - Move Better. Live Better." width="141" height="48" class="kn-brand-logo-img">
                </a>

                {{-- Desktop Nav Links --}}
                <ul class="kn-nav-menu">
                    <li class="kn-nav-item"><a href="{{ route('home') }}" class="active">Home</a></li>
                    <li class="kn-nav-item"><a href="#specialists">Find Doctors</a></li>
                    <li class="kn-nav-item"><a href="#specialities">Specialities</a></li>
                    <li class="kn-nav-item"><a href="#how-it-works">How It Works</a></li>
                    <li class="kn-nav-item"><a href="#about">About Us</a></li>
                    <li class="kn-nav-item"><a href="#faq">FAQ</a></li>
                </ul>

                {{-- Right Nav Actions --}}
                <div class="kn-nav-actions">
                    @auth
                        @if(Auth::user()->role === 'patient')
                            <a href="{{ route('patient.dashboard') }}" class="kn-login-link">Dashboard</a>
                        @elseif(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.appointments.index') }}" class="kn-login-link">Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="kn-login-link">Portal</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="kn-login-link">Login</a>
                    @endauth

                    <a href="#search-bar" class="kn-btn-nav-book">
                        Book Appointment
                    </a>

                    {{-- Mobile Hamburger --}}
                    <button class="kn-mobile-toggle" id="knMobileToggle" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

            </div>
        </div>
    </header>

    {{-- Mobile Menu Drawer --}}
    <div class="kn-mobile-drawer" id="knMobileDrawer">
        <ul class="kn-mobile-menu-list">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#specialists">Find Doctors</a></li>
            <li><a href="#specialities">Specialities</a></li>
            <li><a href="#how-it-works">How It Works</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#faq">FAQ</a></li>
            @auth
                <li><a href="{{ route('patient.dashboard') }}">My Dashboard</a></li>
                <li><a href="{{ route('patient.logout') }}">Logout</a></li>
            @else
                <li><a href="{{ route('login') }}">Patient Login</a></li>
                <li><a href="{{ route('patient.register') }}">Register as Patient</a></li>
                <li><a href="{{ route('admin.login') }}" style="color:#0B3559; font-weight:700;">Staff / Sales / Telecaller Login</a></li>
            @endauth
        </ul>
        <a href="#search-bar" class="kn-btn-primary" style="width: 100%;">
            Book Appointment
        </a>
    </div>

    {{-- ══════════════════════════════════════════════════
         2. FULL PAGE HERO SECTION SLIDER (CAROUSEL)
    ══════════════════════════════════════════════════ --}}
    <section class="kn-hero-wrapper" aria-label="PhysioPii Hero Banner Slider">

        <div class="kn-hero-carousel-container" id="knHeroCarousel">

            @php
                $activeBanners = isset($banners) && $banners->count() > 0 ? $banners : null;
            @endphp

            @if($activeBanners)
                {{-- DYNAMIC ADMIN UPLOADED BANNERS --}}
                @foreach($activeBanners as $index => $banner)
                    <div class="kn-hero-slide {{ $index === 0 ? 'active' : '' }}" data-slide-index="{{ $index }}">
                        {{-- Full-width Background Image & Gradient Layer --}}
                        <div class="kn-hero-bg-layer">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?: 'PhysioPii Healthcare Banner' }}" width="800" height="533" class="kn-hero-bg-img">
                            <div class="kn-hero-bg-overlay"></div>
                        </div>

                        {{-- Slide Content Overlay --}}
                        <div class="kn-hero-inner-container">
                            <div class="kn-hero-content-wrap">
                                @if(!empty($banner->time))
                                    <div class="kn-hero-time-badge">
                                        <i class="fa-regular fa-clock"></i> {{ $banner->time }}
                                    </div>
                                @else
                                    <div class="kn-hero-time-badge">
                                        <span class="kn-time-dot"></span> Live pain-free, live better
                                    </div>
                                @endif

                                @if(!empty($banner->title))
                                    @if($index === 0)
                                        <h1 class="kn-hero-heading">
                                            {{ $banner->title }}
                                        </h1>
                                    @else
                                        <h2 class="kn-hero-heading">
                                            {{ $banner->title }}
                                        </h2>
                                    @endif
                                @endif

                                @if(!empty($banner->description))
                                    <p class="kn-hero-desc">
                                        {{ $banner->description }}
                                    </p>
                                @endif

                                <div class="kn-hero-actions">
                                    <a href="{{ $banner->button_link ?: '#search-bar' }}" class="kn-btn-primary">
                                        {{ $banner->button_text ?: 'Book Appointment' }} <i class="fa-solid fa-arrow-right" style="font-size: 13px;"></i>
                                    </a>
                                    <a href="{{ $banner->button_link_2 ?: '#specialists' }}" class="kn-btn-secondary kn-btn-white-glass">
                                        {{ $banner->button_text_2 ?: 'Find Physiotherapist' }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i>
                                    </a>
                                </div>

                                <div class="kn-hero-guarantee">
                                    <i class="fa-regular fa-circle-check"></i>
                                    <span>Verified experts · No booking fees · Home &amp; Clinic care</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            @else
                {{-- DEFAULT CURATED FALLBACK SLIDES --}}
                {{-- Slide 1 --}}
                <div class="kn-hero-slide active" data-slide-index="0">
                    <div class="kn-hero-bg-layer">
                        <img src="{{ asset('assets/img/hero/hero-1.jpg') }}" alt="Physiotherapist guiding patient arm recovery" width="800" height="533" class="kn-hero-bg-img">
                        <div class="kn-hero-bg-overlay"></div>
                    </div>
                    <div class="kn-hero-inner-container">
                        <div class="kn-hero-content-wrap">
                            <div class="kn-hero-time-badge">
                                <span class="kn-time-dot"></span> Live pain-free, live better
                            </div>
                            <h1 class="kn-hero-heading">
                                Your next chapter starts with better movement.
                            </h1>
                            <p class="kn-hero-desc">
                                Find verified physiotherapists for home visits, in-clinic and online sessions. Personalised care, zero guesswork, recovery that actually lasts.
                            </p>
                            <div class="kn-hero-actions">
                                <a href="#specialists" class="kn-btn-primary">
                                    Find Physiotherapist <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i>
                                </a>
                                <a href="#search-bar" class="kn-btn-secondary kn-btn-white-glass">
                                    Book Appointment
                                </a>
                            </div>
                            <div class="kn-hero-guarantee">
                                <i class="fa-regular fa-circle-check"></i>
                                <span>Verified experts · No booking fees · Your care, your choice</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 2 --}}
                <div class="kn-hero-slide" data-slide-index="1">
                    <div class="kn-hero-bg-layer">
                        <img src="{{ asset('assets/img/hero/hero-2.jpg') }}" alt="Athletic rehabilitation resistance training" width="800" height="533" class="kn-hero-bg-img">
                        <div class="kn-hero-bg-overlay"></div>
                    </div>
                    <div class="kn-hero-inner-container">
                        <div class="kn-hero-content-wrap">
                            <div class="kn-hero-time-badge">
                                <i class="fa-regular fa-clock"></i> Available 24/7 · Doorstep &amp; Clinic
                            </div>
                            <h2 class="kn-hero-heading">
                                A stronger comeback. One step at a time.
                            </h2>
                            <p class="kn-hero-desc">
                                From your first pain-free walk to your next finish line, connect with sports and orthopedic specialists who put your goals first.
                            </p>
                            <div class="kn-hero-actions">
                                <a href="#specialists" class="kn-btn-primary">
                                    Find Physiotherapist <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i>
                                </a>
                                <a href="#search-bar" class="kn-btn-secondary kn-btn-white-glass">
                                    Book Appointment
                                </a>
                            </div>
                            <div class="kn-hero-guarantee">
                                <i class="fa-regular fa-circle-check"></i>
                                <span>Verified experts · No booking fees · Your care, your choice</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 3 --}}
                <div class="kn-hero-slide" data-slide-index="2">
                    <div class="kn-hero-bg-layer">
                        <img src="{{ asset('assets/img/hero/hero-3.jpg') }}" alt="Home virtual video physiotherapy session" width="800" height="593" class="kn-hero-bg-img">
                        <div class="kn-hero-bg-overlay"></div>
                    </div>
                    <div class="kn-hero-inner-container">
                        <div class="kn-hero-content-wrap">
                            <div class="kn-hero-time-badge">
                                <i class="fa-regular fa-clock"></i> Easy Online &amp; Doorstep Booking
                            </div>
                            <h2 class="kn-hero-heading">
                                Feel better. Without going out of your way.
                            </h2>
                            <p class="kn-hero-desc">
                                Choose in-clinic or online physiotherapy that fits your life. Book a verified specialist and start your personalised recovery from home.
                            </p>
                            <div class="kn-hero-actions">
                                <a href="#search-bar" class="kn-btn-primary">
                                    Book Appointment <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i>
                                </a>
                                <a href="#specialists" class="kn-btn-secondary kn-btn-white-glass">
                                    Find Physiotherapist
                                </a>
                            </div>
                            <div class="kn-hero-guarantee">
                                <i class="fa-regular fa-circle-check"></i>
                                <span>Verified experts · No booking fees · Your care, your choice</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Floating Prev / Next Navigation Arrows on Slider Edges --}}
            <button class="kn-hero-nav-arrow prev" id="knFloatPrevBtn" aria-label="Previous slide">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="kn-hero-nav-arrow next" id="knFloatNextBtn" aria-label="Next slide">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            {{-- Hero Slider Bottom Controls Bar --}}
            <div class="kn-hero-controls-bar">
                <div class="kn-hero-inner-container">
                    <div class="kn-hero-controls-inner">
                        <div class="kn-carousel-progress">
                            <div class="kn-dots-track" id="knHeroDotsTrack">
                                @php
                                    $slideCount = $activeBanners ? $activeBanners->count() : 3;
                                @endphp
                                @for($i = 0; $i < $slideCount; $i++)
                                    <button class="kn-dot-btn {{ $i === 0 ? 'active' : '' }}" data-slide-to="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
                                @endfor
                            </div>
                            <div class="kn-counter-text" id="knSlideCounter">
                                01 / {{ $slideCount < 10 ? '0' . $slideCount : $slideCount }}
                            </div>
                        </div>

                        <div class="kn-carousel-arrows">
                            <button class="kn-arrow-btn" id="knPrevBtn" aria-label="Previous slide">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                            <button class="kn-arrow-btn" id="knNextBtn" aria-label="Next slide">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         3. FLOATING APPOINTMENT SEARCH BAR & STATS ROW
    ══════════════════════════════════════════════════ --}}
    <section class="kn-search-outer" id="search-bar">
        <div class="kn-container">
            
            <div class="kn-search-card">
                <div class="kn-search-header-row">
                    <div class="kn-search-title">Find care that fits your schedule</div>
                    <div class="kn-search-tag">Instant appointment booking</div>
                </div>

                <form action="{{ route('home') }}#specialists" method="GET" class="kn-search-form" id="homeDoctorSearchForm">
                    {{-- 1. Location --}}
                    <div class="kn-form-group">
                        <label class="kn-form-label">Location</label>
                        <div class="kn-input-wrap">
                            <i class="fa-solid fa-location-dot"></i>
                            <input type="text" name="location" id="homeSearchLocation" placeholder="e.g. Pune, Mumbai, Delhi or City" value="{{ request('location') }}">
                        </div>
                    </div>

                    {{-- 2. Speciality (Dynamic from database) --}}
                    <div class="kn-form-group">
                        <label class="kn-form-label">Speciality</label>
                        <div class="kn-input-wrap">
                            <i class="fa-solid fa-stethoscope"></i>
                            <select name="specialization" id="homeSearchSpecialization">
                                <option value="">All Specialities</option>
                                @foreach($specializations as $spec)
                                    <option value="{{ $spec->id }}" {{ request('specialization') == $spec->id ? 'selected' : '' }}>
                                        {{ $spec->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- 3. Visit Type --}}
                    <div class="kn-form-group">
                        <label class="kn-form-label">Visit type</label>
                        <div class="kn-input-wrap">
                            <i class="fa-solid fa-building"></i>
                            <select name="visit_type" id="homeSearchVisitType">
                                <option value="all">Clinic &amp; Home Visit</option>
                                <option value="clinic">In-Clinic Visit</option>
                                <option value="home">Home Visit</option>
                                <option value="online">Online Video Consult</option>
                            </select>
                        </div>
                    </div>

                    {{-- 4. Date --}}
                    <div class="kn-form-group">
                        <label class="kn-form-label">Date</label>
                        <div class="kn-input-wrap">
                            <i class="fa-regular fa-calendar-days"></i>
                            <input type="date" name="date" value="{{ request('date') ?? date('Y-m-d') }}">
                        </div>
                    </div>

                    {{-- Search Submit Button --}}
                    <button type="submit" class="kn-btn-search">
                        Search
                    </button>
                </form>
            </div>

            {{-- 4 Metric Stats Strip --}}
            <div class="kn-stats-row">
                <div class="kn-stat-item">
                    <div class="kn-stat-number">150+</div>
                    <div class="kn-stat-label">Verified Specialists</div>
                </div>
                <div class="kn-stat-item">
                    <div class="kn-stat-number">20,000+</div>
                    <div class="kn-stat-label">Patients Treated</div>
                </div>
                <div class="kn-stat-item">
                    <div class="kn-stat-number">4.9/5</div>
                    <div class="kn-stat-label">Average Patient Rating</div>
                </div>
                <div class="kn-stat-item">
                    <div class="kn-stat-number">40+</div>
                    <div class="kn-stat-label">Specialised Conditions</div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         4. SPECIALITIES SECTION ("The right expertise...")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-specialities-section" id="specialities">
        <div class="kn-container">

            <div class="kn-section-header-flex" style="margin-bottom: 36px;">
                <div>
                    <div class="kn-eyebrow">
                        <span class="kn-eyebrow-dot"></span> Explore by condition
                    </div>
                    <h2 class="kn-section-title" style="margin-bottom: 0;">
                        The right expertise. For your recovery.
                    </h2>
                    <p class="kn-section-subtitle" style="margin-top: 8px;">
                        Find clinicians specialized in your specific needs, from joint pain to neurological rehabilitation.
                    </p>
                </div>
                <a href="{{ route('specialities.index') }}" class="kn-view-all-link">
                    View all specialities &amp; doctors <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="kn-spec-grid">
                @php
                    // Pre-defined condition metadata matching the 8 mockup items
                    $specDefaults = [
                        [
                            'name' => 'Back Pain',
                            'icon' => 'fa-solid fa-bone',
                            'desc' => 'Lower back, sciatica & disc issues'
                        ],
                        [
                            'name' => 'Neck & Shoulder',
                            'icon' => 'fa-solid fa-person-arrow-up-from-line',
                            'desc' => 'Stiffness, frozen shoulder & rotator cuff'
                        ],
                        [
                            'name' => 'Knee & Hip',
                            'icon' => 'fa-solid fa-person-walking',
                            'desc' => 'Arthritis, meniscus & ligament rehab'
                        ],
                        [
                            'name' => 'Sports Injuries',
                            'icon' => 'fa-solid fa-person-running',
                            'desc' => 'Sprains, strains & return-to-sport'
                        ],
                        [
                            'name' => 'Post-Surgery',
                            'icon' => 'fa-solid fa-hospital-user',
                            'desc' => 'Joint replacement & surgical rehab'
                        ],
                        [
                            'name' => 'Neuro Rehab',
                            'icon' => 'fa-solid fa-brain',
                            'desc' => "Stroke, Parkinson's & nerve conditions"
                        ],
                        [
                            'name' => "Women's Health",
                            'icon' => 'fa-solid fa-venus',
                            'desc' => 'Prenatal, postpartum & pelvic floor'
                        ],
                        [
                            'name' => 'Geriatric Care',
                            'icon' => 'fa-solid fa-hands-holding-child',
                            'desc' => 'Mobility, balance & fall prevention'
                        ],
                    ];
                @endphp

                @if($specializations && $specializations->count() > 0)
                    {{-- Render dynamically exactly 8 active specializations (2 rows of 4) with admin uploaded icons --}}
                    @foreach($specializations->take(8) as $index => $spec)
                        @php
                            $defaultItem = $specDefaults[$index % count($specDefaults)];
                            $iconClass = $defaultItem['icon'];
                            $desc = !empty($spec->description) ? Str::limit($spec->description, 50) : $defaultItem['desc'];
                        @endphp
                        <a href="#specialists" 
                           class="kn-spec-card kn-spec-filter-trigger"
                           data-spec-id="{{ $spec->id }}"
                           data-spec-name="{{ $spec->name }}"
                           onclick="filterByCondition('{{ addslashes($spec->name) }}', '{{ $spec->id }}', this); return false;">
                            <div class="kn-spec-icon-box">
                                @if(!empty($spec->icon))
                                    <img src="{{ asset('images/specializations/' . $spec->icon) }}"
                                         alt="{{ $spec->name }}"
                                         width="28"
                                         height="28"
                                         class="kn-spec-uploaded-icon"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                    <i class="{{ $iconClass }}" style="display: none;"></i>
                                @else
                                    <i class="{{ $iconClass }}"></i>
                                @endif
                            </div>
                            <h3 class="kn-spec-title">{{ $spec->name }}</h3>
                            <p class="kn-spec-desc">{{ $desc }}</p>
                        </a>
                    @endforeach

                    {{-- If fewer than 8 in DB, render remaining default slots --}}
                    @for($i = $specializations->count(); $i < 8; $i++)
                        @php $item = $specDefaults[$i]; @endphp
                        <a href="#specialists" 
                           class="kn-spec-card kn-spec-filter-trigger"
                           data-spec-id=""
                           data-spec-name="{{ $item['name'] }}"
                           onclick="filterByCondition('{{ addslashes($item['name']) }}', null, this); return false;">
                            <div class="kn-spec-icon-box">
                                <i class="{{ $item['icon'] }}"></i>
                            </div>
                            <h3 class="kn-spec-title">{{ $item['name'] }}</h3>
                            <p class="kn-spec-desc">{{ $item['desc'] }}</p>
                        </a>
                    @endfor
                @else
                    {{-- Fallback matching exact mockup --}}
                    @foreach($specDefaults as $item)
                        <a href="#specialists" 
                           class="kn-spec-card kn-spec-filter-trigger"
                           data-spec-id=""
                           data-spec-name="{{ $item['name'] }}"
                           onclick="filterByCondition('{{ addslashes($item['name']) }}', null, this); return false;">
                            <div class="kn-spec-icon-box">
                                <i class="{{ $item['icon'] }}"></i>
                            </div>
                            <h3 class="kn-spec-title">{{ $item['name'] }}</h3>
                            <p class="kn-spec-desc">{{ $item['desc'] }}</p>
                        </a>
                    @endforeach
                @endif
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         5. FEATURED DOCTORS ("Meet your recovery partners")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-doctors-section" id="specialists">
        <div class="kn-container">

            <div class="kn-section-header-flex">
                <div>
                    <div class="kn-eyebrow">
                        <span class="kn-eyebrow-dot"></span> Our specialists
                    </div>
                    <h2 class="kn-section-title" style="margin-bottom: 0;">
                        Meet your recovery partners
                    </h2>
                    <p class="kn-section-subtitle" style="margin-top: 8px;">
                        Trusted, qualified physiotherapists dedicated to getting you back to what you love.
                    </p>
                    <div id="doctorFilterStatus" style="display: none; margin-top: 14px;">
                        <span class="kn-active-filter-badge">
                            Filtered by: <strong id="currentFilterText"></strong>
                            <span class="kn-active-filter-clear" onclick="clearDoctorFilter()" title="Clear filter">&times; Clear</span>
                        </span>
                    </div>
                </div>
                <a href="#specialists" class="kn-view-all-link" onclick="clearDoctorFilter()">
                    View all specialists <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="kn-doctors-grid" id="knDoctorsGrid">
                @php
                    // Fallback doctor mockup details matching the screenshots
                    $defaultDoctorProfiles = [
                        [
                            'name' => 'Dr. Sarah Miller',
                            'role' => 'Lead Musculoskeletal Physiotherapist',
                            'exp' => '12 yrs exp',
                            'speciality' => 'Back Pain',
                            'spec_id' => '1',
                            'tags' => ['Back Pain', 'Sports Injuries', 'Manual Therapy'],
                            'rating' => '4.9',
                            'reviews' => '124',
                            'fee' => '₹800',
                            'location' => 'Central Clinic & Home Visits',
                            'img' => asset('assets/img/doctors/doctor-01.jpg')
                        ],
                        [
                            'name' => 'Dr. James Wilson',
                            'role' => 'Senior Sports Rehabilitation Specialist',
                            'exp' => '9 yrs exp',
                            'speciality' => 'Sports Injuries',
                            'spec_id' => '4',
                            'tags' => ['Knee Rehab', 'Post-Surgery', 'Return to Sport', 'Sports Injuries'],
                            'rating' => '4.9',
                            'reviews' => '98',
                            'fee' => '₹950',
                            'location' => 'West End Clinic & Home Visits',
                            'img' => asset('assets/img/doctors/doctor-02.jpg')
                        ],
                        [
                            'name' => 'Dr. Priya Patel',
                            'role' => 'Neurological & Geriatric Rehabilitation',
                            'exp' => '11 yrs exp',
                            'speciality' => 'Neuro Rehab',
                            'spec_id' => '6',
                            'tags' => ['Stroke Rehab', 'Balance & Gait', 'Home Visits', 'Neuro Rehab', 'Geriatric Care'],
                            'rating' => '4.8',
                            'reviews' => '86',
                            'fee' => '₹900',
                            'location' => 'North Clinic & Home Visits',
                            'img' => asset('assets/img/doctors/doctor-03.jpg')
                        ]
                    ];
                @endphp

                @if($doctors && $doctors->count() > 0)
                    {{-- 1. Render Real Database Doctors --}}
                    @foreach($doctors->take(6) as $idx => $doc)
                        @php
                            $docName = $doc->name ?? 'Specialist Doctor';
                            if (!str_starts_with(strtolower($docName), 'dr.')) {
                                $docName = 'Dr. ' . $docName;
                            }

                            // Image determination
                            $docImg = $defaultDoctorProfiles[$idx % 3]['img'];
                            if (!empty($doc->profile_img)) {
                                $docImg = asset($doc->profile_img);
                            } elseif (!empty($doc->profile->profile_img)) {
                                $docImg = asset($doc->profile->profile_img);
                            }

                            // Qualifications & Experience
                            $qual = $doc->profile->qualification ?? 'MPT - Physiotherapy';
                            $exp = ($doc->profile->experience_years ?? 8) . ' yrs exp';
                            $specId = $doc->profile->specialization ?? '';
                            $specName = $doc->profile->specializationdata->name ?? ($defaultDoctorProfiles[$idx % 3]['speciality']);

                            // Fee
                            $feeVal = '₹800';
                            if (!empty($doc->fee->doctor_fee)) {
                                $feeVal = '₹' . number_format($doc->fee->doctor_fee);
                            } elseif (!empty($doc->profile->consultation_fee)) {
                                $feeVal = '₹' . number_format($doc->profile->consultation_fee);
                            }

                            $locText = $doc->profile->clinic_address ?? ($doc->address ?? 'Central Clinic & Home Visits');
                            $cleanLoc = Str::limit($locText, 30);
                        @endphp

                        <div class="kn-doctor-card"
                             data-doctor-id="{{ $doc->id }}"
                             data-spec-id="{{ $specId }}"
                             data-spec-name="{{ strtolower($specName) }}"
                             data-location="{{ strtolower($locText) }}"
                             data-tags="{{ strtolower($specName . ' ' . $qual) }}">
                            <div class="kn-doctor-media">
                                <img src="{{ $docImg }}" alt="{{ $docName }}" width="630" height="420" loading="lazy" onerror="this.src='{{ $defaultDoctorProfiles[$idx % 3]['img'] }}';">
                                <div class="kn-doctor-rating-badge">
                                    <i class="fa-solid fa-star"></i> 4.9 ({{ 45 + ($doc->id * 7) }} reviews)
                                </div>
                            </div>
                            <div class="kn-doctor-body">
                                <h3 class="kn-doctor-name">{{ $docName }}</h3>
                                <div class="kn-doctor-exp">{{ $qual }} · {{ $exp }}</div>
                                
                                <div class="kn-doctor-tags">
                                    <span class="kn-doctor-pill">{{ $specName }}</span>
                                    <span class="kn-doctor-pill">Rehabilitation</span>
                                </div>

                                <div class="kn-doctor-availabilities">
                                    <span><i class="fa-solid fa-check"></i> In-Clinic</span>
                                    <span><i class="fa-solid fa-check"></i> Home Visit</span>
                                </div>

                                <div class="kn-doctor-location">
                                    <i class="fa-solid fa-location-dot"></i> {{ $cleanLoc }}
                                </div>

                                <div class="kn-doctor-divider"></div>

                                <div class="kn-doctor-footer">
                                    <div class="kn-doctor-fee-box">
                                        <div class="kn-doctor-fee-amount">{{ $feeVal }}</div>
                                        <div class="kn-doctor-fee-period">per session</div>
                                    </div>
                                    <div class="kn-doctor-actions">
                                        <a href="{{ route('doctor.profile', $doc->id) }}" class="kn-btn-doc-profile">
                                            View Profile
                                        </a>
                                        <a href="{{ route('doctor.booking', $doc->id) }}" class="kn-btn-doc-book">
                                            Book Appointment
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Fill up to 3 cards if fewer in DB --}}
                    @for($i = $doctors->count(); $i < 3; $i++)
                        @php $docDef = $defaultDoctorProfiles[$i]; @endphp
                        <div class="kn-doctor-card"
                             data-doctor-id=""
                             data-spec-id="{{ $docDef['spec_id'] ?? '' }}"
                             data-spec-name="{{ strtolower($docDef['speciality'] ?? '') }}"
                             data-location="{{ strtolower($docDef['location'] ?? '') }}"
                             data-tags="{{ strtolower(implode(' ', $docDef['tags'] ?? [])) }}">
                            <div class="kn-doctor-media">
                                <img src="{{ $docDef['img'] }}" alt="{{ $docDef['name'] }}" width="630" height="420" loading="lazy">
                                <div class="kn-doctor-rating-badge">
                                    <i class="fa-solid fa-star"></i> {{ $docDef['rating'] }} ({{ $docDef['reviews'] }} reviews)
                                </div>
                            </div>
                            <div class="kn-doctor-body">
                                <h3 class="kn-doctor-name">{{ $docDef['name'] }}</h3>
                                <div class="kn-doctor-exp">{{ $docDef['role'] }} · {{ $docDef['exp'] }}</div>
                                
                                <div class="kn-doctor-tags">
                                    @foreach($docDef['tags'] as $tag)
                                        <span class="kn-doctor-pill">{{ $tag }}</span>
                                    @endforeach
                                </div>

                                <div class="kn-doctor-availabilities">
                                    <span><i class="fa-solid fa-check"></i> In-Clinic</span>
                                    <span><i class="fa-solid fa-check"></i> Home Visit</span>
                                </div>

                                <div class="kn-doctor-location">
                                    <i class="fa-solid fa-location-dot"></i> {{ $docDef['location'] }}
                                </div>

                                <div class="kn-doctor-divider"></div>

                                <div class="kn-doctor-footer">
                                    <div class="kn-doctor-fee-box">
                                        <div class="kn-doctor-fee-amount">{{ $docDef['fee'] }}</div>
                                        <div class="kn-doctor-fee-period">per session</div>
                                    </div>
                                    <div class="kn-doctor-actions">
                                        <a href="#search-bar" class="kn-btn-doc-profile">
                                            View Profile
                                        </a>
                                        <a href="#search-bar" class="kn-btn-doc-book">
                                            Book Appointment
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor

                @else
                    {{-- 2. Fallback Cards matching Mockup --}}
                    @foreach($defaultDoctorProfiles as $docDef)
                        <div class="kn-doctor-card"
                             data-doctor-id=""
                             data-spec-id="{{ $docDef['spec_id'] ?? '' }}"
                             data-spec-name="{{ strtolower($docDef['speciality'] ?? '') }}"
                             data-location="{{ strtolower($docDef['location'] ?? '') }}"
                             data-tags="{{ strtolower(implode(' ', $docDef['tags'] ?? [])) }}">
                            <div class="kn-doctor-media">
                                <img src="{{ $docDef['img'] }}" alt="{{ $docDef['name'] }}" width="630" height="420" loading="lazy">
                                <div class="kn-doctor-rating-badge">
                                    <i class="fa-solid fa-star"></i> {{ $docDef['rating'] }} ({{ $docDef['reviews'] }} reviews)
                                </div>
                            </div>
                            <div class="kn-doctor-body">
                                <h3 class="kn-doctor-name">{{ $docDef['name'] }}</h3>
                                <div class="kn-doctor-exp">{{ $docDef['role'] }} · {{ $docDef['exp'] }}</div>
                                
                                <div class="kn-doctor-tags">
                                    @foreach($docDef['tags'] as $tag)
                                        <span class="kn-doctor-pill">{{ $tag }}</span>
                                    @endforeach
                                </div>

                                <div class="kn-doctor-availabilities">
                                    <span><i class="fa-solid fa-check"></i> In-Clinic</span>
                                    <span><i class="fa-solid fa-check"></i> Home Visit</span>
                                </div>

                                <div class="kn-doctor-location">
                                    <i class="fa-solid fa-location-dot"></i> {{ $docDef['location'] }}
                                </div>

                                <div class="kn-doctor-divider"></div>

                                <div class="kn-doctor-footer">
                                    <div class="kn-doctor-fee-box">
                                        <div class="kn-doctor-fee-amount">{{ $docDef['fee'] }}</div>
                                        <div class="kn-doctor-fee-period">per session</div>
                                    </div>
                                    <div class="kn-doctor-actions">
                                        <a href="#search-bar" class="kn-btn-doc-profile">
                                            View Profile
                                        </a>
                                        <a href="#search-bar" class="kn-btn-doc-book">
                                            Book Appointment
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- Empty state when zero doctors match filter --}}
                <div id="noDoctorsFound" style="display: none; grid-column: 1 / -1; text-align: center; padding: 48px 20px; background: #ffffff; border: 1.5px dashed var(--card-border); border-radius: var(--radius-lg); margin-top: 10px;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--brand-teal-light); color: var(--brand-teal); display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 14px;">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h3 style="font-size: 19px; font-weight: 700; color: var(--text-primary); margin-bottom: 6px;">No specialists match this filter</h3>
                    <p style="font-size: 14px; color: var(--text-muted); max-width: 480px; margin: 0 auto 18px;">Try clearing your filter or searching for another condition or location.</p>
                    <button type="button" class="kn-btn-primary" onclick="clearDoctorFilter()" style="cursor: pointer; border: none; padding: 10px 24px;">
                        View All Specialists
                    </button>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         6. VALUE PROPOSITION ("Expert care, without the extra steps")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-values-section">
        <div class="kn-container">

            <div class="kn-section-header">
                <div class="kn-eyebrow">
                    <span class="kn-eyebrow-dot"></span> Why choose us
                </div>
                <h2 class="kn-section-title">
                    Expert care, without the extra steps
                </h2>
                <p class="kn-section-subtitle">
                    We've removed the friction from finding and booking great physiotherapy care.
                </p>
            </div>

            <div class="kn-values-grid">
                {{-- Feature 1 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="kn-value-title">Vetted &amp; Verified Specialists</h3>
                    <p class="kn-value-desc">
                        Every physiotherapist is thoroughly screened, certified, and background checked before joining our network.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <h3 class="kn-value-title">Zero Wait Times</h3>
                    <p class="kn-value-desc">
                        Book in minutes. Same-day and next-day appointments are frequently available to start your recovery immediately.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-solid fa-house-medical"></i>
                    </div>
                    <h3 class="kn-value-title">In-Clinic or at Home</h3>
                    <p class="kn-value-desc">
                        Choose between visiting a modern clinic or having an expert clinician come directly to your living room.
                    </p>
                </div>

                {{-- Feature 4 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <h3 class="kn-value-title">Personalised Recovery Plans</h3>
                    <p class="kn-value-desc">
                        Tailored exercise and therapy programs built around your specific recovery goals, routine, and lifestyle.
                    </p>
                </div>

                {{-- Feature 5 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h3 class="kn-value-title">Transparent Pricing</h3>
                    <p class="kn-value-desc">
                        Clear upfront session fees with no surprise costs, hidden platform fees, or confusing medical billing.
                    </p>
                </div>

                {{-- Feature 6 --}}
                <div class="kn-value-card">
                    <div class="kn-value-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3 class="kn-value-title">Continuous Progress Tracking</h3>
                    <p class="kn-value-desc">
                        Digital outcome tracking so you and your clinician see measurable results session after session.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         7. HOW IT WORKS ("Your appointment, in four easy steps")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-steps-section" id="how-it-works">
        <div class="kn-container">

            <div class="kn-section-header">
                <div class="kn-eyebrow">
                    <span class="kn-eyebrow-dot"></span> Simple process
                </div>
                <h2 class="kn-section-title">
                    Your appointment, in four easy steps
                </h2>
                <p class="kn-section-subtitle">
                    Getting back to full strength has never been this straightforward.
                </p>
            </div>

            <div class="kn-steps-grid">
                {{-- Step 1 --}}
                <div class="kn-step-card">
                    <div class="kn-step-icon-wrap">
                        <span class="kn-step-number-badge">1</span>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 class="kn-step-title">Search</h3>
                    <p class="kn-step-desc">
                        Find specialists by condition, location, or preferred treatment type.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="kn-step-card">
                    <div class="kn-step-icon-wrap">
                        <span class="kn-step-number-badge">2</span>
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h3 class="kn-step-title">Select Clinician</h3>
                    <p class="kn-step-desc">
                        Compare profiles, reviews, qualifications, and upfront pricing.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="kn-step-card">
                    <div class="kn-step-icon-wrap">
                        <span class="kn-step-number-badge">3</span>
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3 class="kn-step-title">Book Online</h3>
                    <p class="kn-step-desc">
                        Choose a time slot that fits your schedule with instant confirmation.
                    </p>
                </div>

                {{-- Step 4 --}}
                <div class="kn-step-card">
                    <div class="kn-step-icon-wrap">
                        <span class="kn-step-number-badge">4</span>
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3 class="kn-step-title">Begin Recovery</h3>
                    <p class="kn-step-desc">
                        Meet your physiotherapist in-clinic or at home and start feeling better.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         8. SPLIT FEATURE ("Because moving well changes everything")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-split-section" id="about">
        <div class="kn-container">
            <div class="kn-split-grid">
                
                {{-- Left Image with Badge --}}
                <div class="kn-split-visual">
                    <div class="kn-split-img-box">
                        <img src="{{ asset('assets/img/hero/split-feature.jpg') }}" alt="Physiotherapist consulting with patient" width="800" height="535" loading="lazy">
                    </div>
                    <div class="kn-split-badge-card">
                        <i class="fa-solid fa-award"></i>
                        <div>
                            <div class="kn-split-badge-title">98% Patient Satisfaction</div>
                            <p>Based on verified post-treatment reviews</p>
                        </div>
                    </div>
                </div>

                {{-- Right Mission Content --}}
                <div class="kn-split-content">
                    <div class="kn-eyebrow">
                        <span class="kn-eyebrow-dot"></span> Our mission
                    </div>
                    <h2 class="kn-split-title">
                        Because moving well changes everything
                    </h2>
                    <p class="kn-split-desc">
                        Pain doesn't just limit your movement — it shrinks your world. Our mission is to connect you with care that restores your freedom, independence, and joy in daily life.
                    </p>
                    
                    <ul class="kn-split-bullets">
                        <li class="kn-split-bullet-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Evidence-based clinical treatments that target the root cause, not just symptoms</span>
                        </li>
                        <li class="kn-split-bullet-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Dedicated one-on-one attention throughout your entire recovery journey</span>
                        </li>
                        <li class="kn-split-bullet-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Continuous guidance with tailored home exercises to prevent re-injury</span>
                        </li>
                    </ul>

                    <a href="#specialists" class="kn-btn-primary">
                        Find Your Specialist <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         9. PRACTITIONER BANNER (Dark Teal Box)
    ══════════════════════════════════════════════════ --}}
    <section class="kn-banner-wrap">
        <div class="kn-container">
            <div class="kn-practitioner-box">
                <div>
                    <div class="kn-banner-eyebrow">For Practitioners</div>
                    <h2 class="kn-banner-title">
                        More time for your patients. More room for your practice.
                    </h2>
                    <p class="kn-banner-desc">
                        Join our network of elite physiotherapists. Grow your client base, manage appointments effortlessly, and keep 100% control over your schedule and rates.
                    </p>
                    <a href="{{ route('login') }}" class="kn-btn-white">
                        Join as a Physiotherapist <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="kn-banner-img-box">
                    <img src="{{ asset('assets/img/hero/practitioners.jpg') }}" alt="Team of verified physiotherapists" width="800" height="1000" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         10. TESTIMONIALS SECTION ("Life feels better...")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-testimonials-section">
        <div class="kn-container">

            <div class="kn-section-header">
                <div class="kn-eyebrow">
                    <span class="kn-eyebrow-dot"></span> Patient stories
                </div>
                <h2 class="kn-section-title">
                    Life feels better when you move better
                </h2>
                <p class="kn-section-subtitle">
                    See how personalised physiotherapy transformed everyday life for our patients.
                </p>
                <div class="kn-overall-rating-badge">
                    <i class="fa-solid fa-star"></i>
                    <span>4.9 / 5 Overall Patient Rating</span>
                </div>
            </div>

            <div class="kn-reviews-grid">
                {{-- Review 1 --}}
                <div class="kn-review-card">
                    <div class="kn-review-stars">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="kn-review-quote">
                        "After months of persistent lower back pain, my therapist identified the root cause in session one. Within 4 weeks, I was back to running 5k completely pain-free."
                    </p>
                    <div class="kn-reviewer-row">
                        <img src="{{ asset('assets/img/patients/patient1.jpg') }}" alt="Marcus Thorne" width="44" height="44" class="kn-reviewer-avatar" loading="lazy">
                        <div class="kn-reviewer-info">
                            <h3>Marcus Thorne</h3>
                            <p>Recovered from Lumbar Disc Herniation</p>
                        </div>
                    </div>
                </div>

                {{-- Review 2 --}}
                <div class="kn-review-card">
                    <div class="kn-review-stars">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="kn-review-quote">
                        "The convenience of home visits made all the difference for my post-knee surgery rehab. The exercises were clear and the progress tracking kept me motivated every day."
                    </p>
                    <div class="kn-reviewer-row">
                        <img src="{{ asset('assets/img/patients/patient2.jpg') }}" alt="Eleanor Vance" width="44" height="44" class="kn-reviewer-avatar" loading="lazy">
                        <div class="kn-reviewer-info">
                            <h3>Eleanor Vance</h3>
                            <p>Total Knee Replacement Rehab</p>
                        </div>
                    </div>
                </div>

                {{-- Review 3 --}}
                <div class="kn-review-card">
                    <div class="kn-review-stars">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="kn-review-quote">
                        "Booking was effortless and my therapist was exceptionally thorough. She explained every exercise and tailored everything to my busy work schedule."
                    </p>
                    <div class="kn-reviewer-row">
                        <img src="{{ asset('assets/img/patients/patient3.jpg') }}" alt="David Chen" width="44" height="44" class="kn-reviewer-avatar" loading="lazy">
                        <div class="kn-reviewer-info">
                            <h3>David Chen</h3>
                            <p>Shoulder Impingement Recovery</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         11. FAQ ACCORDION + SUPPORT CARD
    ══════════════════════════════════════════════════ --}}
    <section class="kn-faq-section" id="faq">
        <div class="kn-container">
            <div class="kn-faq-layout">
                
                {{-- Left Text & Support Box --}}
                <div>
                    <div class="kn-eyebrow">
                        <span class="kn-eyebrow-dot"></span> FAQS
                    </div>
                    <h2 class="kn-section-title" style="text-align: left;">
                        A little clarity, a lot of confidence
                    </h2>
                    <p class="kn-section-subtitle" style="text-align: left;">
                        Got questions? We've got answers. If you can't find what you need, our care team is always here to help.
                    </p>

                    <div class="kn-support-box">
                        <div class="kn-support-box-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h3>Need help deciding?</h3>
                        <p>Our clinical care coordinators can help match you with the right specialist for your situation.</p>
                        <a href="tel:+918855088426" class="kn-btn-secondary" style="background: #ffffff; width: 100%;">
                            Contact Care Team
                        </a>
                    </div>
                </div>

                {{-- Right Interactive Accordion --}}
                <div class="kn-accordion">
                    {{-- FAQ 1 --}}
                    <div class="kn-faq-item active">
                        <button class="kn-faq-trigger" type="button">
                            <span>What should I expect during my first session?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            Your physiotherapist will conduct a comprehensive clinical assessment of your movement, posture, pain triggers, and medical history. Together, you will design a personalized recovery roadmap and begin initial treatment or gentle corrective exercises.
                        </div>
                    </div>

                    {{-- FAQ 2 --}}
                    <div class="kn-faq-item">
                        <button class="kn-faq-trigger" type="button">
                            <span>Do I need a doctor's referral to book?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            No referral is needed! You can self-refer and schedule an appointment directly with any licensed physiotherapist on our platform.
                        </div>
                    </div>

                    {{-- FAQ 3 --}}
                    <div class="kn-faq-item">
                        <button class="kn-faq-trigger" type="button">
                            <span>How do home visit appointments work?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            Your physiotherapist will travel directly to your home with all required therapeutic equipment. All you need is a comfortable, well-lit space where you can comfortably move and sit or lie down.
                        </div>
                    </div>

                    {{-- FAQ 4 --}}
                    <div class="kn-faq-item">
                        <button class="kn-faq-trigger" type="button">
                            <span>Can I reschedule or cancel my appointment?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            Yes. You can easily reschedule or cancel your session with full flexibility up to 24 hours prior to the scheduled appointment without any penalty.
                        </div>
                    </div>

                    {{-- FAQ 5 --}}
                    <div class="kn-faq-item">
                        <button class="kn-faq-trigger" type="button">
                            <span>Is physiotherapy covered by insurance?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            Most private health insurance providers and medical reimbursement policies cover consultations and physical therapy provided by registered practitioners. An itemized invoice is provided instantly after each session.
                        </div>
                    </div>

                    {{-- FAQ 6 --}}
                    <div class="kn-faq-item">
                        <button class="kn-faq-trigger" type="button">
                            <span>Which areas in Mumbai do your physiotherapists cover for home visits?</span>
                            <i class="fa-solid fa-plus kn-faq-icon"></i>
                        </button>
                        <div class="kn-faq-panel">
                            PhysioPii provides verified home visit and in-clinic physiotherapists across Mumbai including South Mumbai, Dadar, Worli, Bandra, Juhu, Andheri, Powai, Goregaon, Malad, Borivali, Chembur, Thane, and Navi Mumbai.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         12. HEALTH ARTICLES ("Good advice for a healthier you")
    ══════════════════════════════════════════════════ --}}
    <section class="kn-articles-section">
        <div class="kn-container">

            <div class="kn-section-header-flex">
                <div>
                    <div class="kn-eyebrow">
                        <span class="kn-eyebrow-dot"></span> Health resources
                    </div>
                    <h2 class="kn-section-title" style="margin-bottom: 0;">
                        Good advice for a healthier you
                    </h2>
                    <p class="kn-section-subtitle" style="margin-top: 8px;">
                        Evidence-based guides, recovery tips, and wellness insights from our clinical experts.
                    </p>
                </div>
                <a href="#specialists" class="kn-view-all-link">
                    Explore all articles <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="kn-articles-grid">
                {{-- Article 1 --}}
                <div class="kn-article-card">
                    <div class="kn-article-img">
                        <img src="{{ asset('assets/img/features/feature-01.jpg') }}" alt="Desk Posture and Neck Pain" width="600" height="600" loading="lazy">
                    </div>
                    <div class="kn-article-body">
                        <div class="kn-article-tag">Ergonomics · 4 min read</div>
                        <h3 class="kn-article-title">Desk Posture and Neck Pain: 5 Simple Changes You Can Make Today</h3>
                        <a href="#specialists" class="kn-article-link">
                            Read desk posture guide <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>

                {{-- Article 2 --}}
                <div class="kn-article-card">
                    <div class="kn-article-img">
                        <img src="{{ asset('assets/img/features/feature-02.jpg') }}" alt="Runner stretching hamstring" width="600" height="600" loading="lazy">
                    </div>
                    <div class="kn-article-body">
                        <div class="kn-article-tag">Sports Rehab · 5 min read</div>
                        <h3 class="kn-article-title">When to Ice vs. Heat: The Complete Injury Recovery Guide</h3>
                        <a href="#specialists" class="kn-article-link">
                            Read injury recovery guide <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>

                {{-- Article 3 --}}
                <div class="kn-article-card">
                    <div class="kn-article-img">
                        <img src="{{ asset('assets/img/features/feature-03.jpg') }}" alt="Physiotherapist assisting senior" width="600" height="600" loading="lazy">
                    </div>
                    <div class="kn-article-body">
                        <div class="kn-article-tag">Joint Health · 6 min read</div>
                        <h3 class="kn-article-title">Managing Knee Osteoarthritis: Exercises That Actually Help</h3>
                        <a href="#specialists" class="kn-article-link">
                            Read knee pain guide <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>

                {{-- Article 4 --}}
                <div class="kn-article-card">
                    <div class="kn-article-img">
                        <img src="{{ asset('assets/img/features/feature-04.jpg') }}" alt="Two people walking outside" width="600" height="600" loading="lazy">
                    </div>
                    <div class="kn-article-body">
                        <div class="kn-article-tag">Recovery · 4 min read</div>
                        <h3 class="kn-article-title">Walking for Spinal Health: Why Movement Is the Best Medicine</h3>
                        <a href="#specialists" class="kn-article-link">
                            Read spinal health guide <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         13. PRE-FOOTER CTA SECTION
    ══════════════════════════════════════════════════ --}}
    <section class="kn-prefooter-cta-wrap">
        <div class="kn-container">
            <div class="kn-prefooter-cta">
                <div class="kn-cta-top-icon">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h2 class="kn-cta-title">Start Your Recovery Journey Today</h2>
                <p class="kn-cta-subtitle">
                    Connect with certified physiotherapists for in-clinic or at-home appointments.
                </p>
                <div class="kn-cta-buttons">
                    <a href="#search-bar" class="kn-btn-primary">
                        Book Appointment <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i>
                    </a>
                    <a href="#specialists" class="kn-btn-secondary">
                        Find Specialists
                    </a>
                </div>
                <div class="kn-cta-note">
                    No referral needed · Free cancellation up to 24h before
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════
         14. MODERN DARK FOOTER
    ══════════════════════════════════════════════════ --}}
    <footer class="kn-footer">
        <div class="kn-container">

            <div class="kn-footer-grid">
                {{-- Col 1: Brand --}}
                <div>
                    <a href="{{ route('home') }}" style="display: inline-block; margin-bottom: 18px; text-decoration: none;" aria-label="PhysioPii Home">
                        <div style="background: #ffffff; padding: 6px 14px; border-radius: 10px; display: inline-flex; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                            <img src="{{ asset('logo-sm.png') }}" alt="PhysioPii - Move Better. Live Better." width="112" height="38" style="height: 38px; width: auto; max-width: 165px; object-fit: contain; display: block;">
                        </div>
                    </a>
                    <p class="kn-footer-desc">
                        Connecting you with certified physiotherapy specialists in Mumbai and across India for comprehensive in-clinic and at-home rehabilitation.
                    </p>
                </div>

                {{-- Col 2: Specialties --}}
                <div class="kn-footer-col">
                    <h3>Specialities</h3>
                    <ul class="kn-footer-links">
                        <li><a href="#specialists" onclick="filterByCondition('Back Pain', null, this); return false;">Back Pain</a></li>
                        <li><a href="#specialists" onclick="filterByCondition('Knee', null, this); return false;">Knee Rehab</a></li>
                        <li><a href="#specialists" onclick="filterByCondition('Sports', null, this); return false;">Sports Injury</a></li>
                        <li><a href="#specialists" onclick="filterByCondition('Post-Surgery', null, this); return false;">Post-Surgery</a></li>
                        <li><a href="#specialists" onclick="filterByCondition('Neuro', null, this); return false;">Neuro Rehab</a></li>
                        <li><a href="{{ route('specialities.index') }}" style="color: #38bdf8; font-weight: 700;">View All Specialities &rarr;</a></li>
                    </ul>
                </div>

                {{-- Col 3: Company --}}
                <div class="kn-footer-col">
                    <h3>Company</h3>
                    <ul class="kn-footer-links">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#specialists">Specialists</a></li>
                        <li><a href="{{ route('login') }}">Careers</a></li>
                        <li><a href="mailto:contact@physiopii.in">Contact</a></li>
                    </ul>
                </div>

                {{-- Col 4: Patients --}}
                <div class="kn-footer-col">
                    <h3>Patients</h3>
                    <ul class="kn-footer-links">
                        <li><a href="#search-bar">Book Appointment</a></li>
                        <li><a href="#search-bar">Home Visits</a></li>
                        <li><a href="#search-bar">Online Consult</a></li>
                        <li><a href="#specialists">Patient Reviews</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>

                {{-- Col 5: Contact --}}
                <div class="kn-footer-col">
                    <h3>Contact</h3>
                    <div class="kn-footer-contact-item">
                        <i class="fa-regular fa-envelope"></i>
                        <a href="mailto:contact@physiopii.in" style="color: #94a3b8;">contact@physiopii.in</a>
                    </div>
                    <div class="kn-footer-contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+918855088426" style="color: #94a3b8;">+91 8855088426</a>
                    </div>
                    <div class="kn-footer-contact-item">
                        <i class="fa-regular fa-clock"></i>
                        <span>Mon - Sun: 8:00 AM - 8:00 PM</span>
                    </div>
                </div>
            </div>

            <div class="kn-footer-bottom">
                <div>&copy; {{ date('Y') }} PhysioPii Healthcare. All rights reserved.</div>
                <div class="kn-footer-legal-links">
                    <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                    <a href="{{ route('terms.conditions') }}">Terms of Service</a>
                    <a href="{{ route('privacy.policy') }}#sec-15">Cookie Policy</a>
                    <a href="{{ url('/sitemap.xml') }}">Sitemap</a>
                </div>
            </div>

        </div>
    </footer>

</div>{{-- /kn-main-wrapper --}}

{{-- ══════════════════════════════════════════════════
     INTERACTIVE JAVASCRIPT: HERO CAROUSEL & ACCORDION
══════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Sticky Navbar shadow on scroll
    var navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // 2. Mobile Drawer Toggle
    var mobileToggle = document.getElementById('knMobileToggle');
    var mobileDrawer = document.getElementById('knMobileDrawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function () {
            mobileDrawer.classList.toggle('open');
            var icon = mobileToggle.querySelector('i');
            if (mobileDrawer.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            } else {
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        });

        // Close drawer on link click
        mobileDrawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileDrawer.classList.remove('open');
                var icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            });
        });
    }

    // 3. Hero Carousel Logic (3 Slides)
    var slides = document.querySelectorAll('.kn-hero-slide');
    var dotBtns = document.querySelectorAll('.kn-dot-btn');
    var counterText = document.getElementById('knSlideCounter');
    var prevBtn = document.getElementById('knPrevBtn');
    var nextBtn = document.getElementById('knNextBtn');
    var currentSlide = 0;
    var totalSlides = slides.length;
    var slideInterval = null;

    function showSlide(index) {
        if (index < 0) {
            currentSlide = totalSlides - 1;
        } else if (index >= totalSlides) {
            currentSlide = 0;
        } else {
            currentSlide = index;
        }

        slides.forEach(function (slide, i) {
            if (i === currentSlide) {
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
            }
        });

        dotBtns.forEach(function (btn, i) {
            if (i === currentSlide) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        if (counterText && totalSlides > 0) {
            var num = currentSlide + 1;
            var totalStr = totalSlides < 10 ? '0' + totalSlides : totalSlides;
            var currentStr = num < 10 ? '0' + num : num;
            counterText.textContent = currentStr + ' / ' + totalStr;
        }
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    function startAutoSlide() {
        stopAutoSlide();
        if (totalSlides > 1) {
            slideInterval = setInterval(nextSlide, 6000);
        }
    }

    function stopAutoSlide() {
        if (slideInterval) {
            clearInterval(slideInterval);
            slideInterval = null;
        }
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            nextSlide();
            startAutoSlide();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            prevSlide();
            startAutoSlide();
        });
    }

    var floatPrevBtn = document.getElementById('knFloatPrevBtn');
    var floatNextBtn = document.getElementById('knFloatNextBtn');

    if (floatNextBtn) {
        floatNextBtn.addEventListener('click', function () {
            nextSlide();
            startAutoSlide();
        });
    }

    if (floatPrevBtn) {
        floatPrevBtn.addEventListener('click', function () {
            prevSlide();
            startAutoSlide();
        });
    }

    dotBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetIndex = parseInt(this.getAttribute('data-slide-to'), 10);
            showSlide(targetIndex);
            startAutoSlide();
        });
    });

    var carouselBox = document.getElementById('knHeroCarousel');
    if (carouselBox) {
        carouselBox.addEventListener('mouseenter', stopAutoSlide);
        carouselBox.addEventListener('mouseleave', startAutoSlide);

        // Touch Swipe Support
        var touchStartX = 0;
        var touchEndX = 0;
        carouselBox.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        carouselBox.addEventListener('touchend', function (e) {
            touchEndX = e.changedTouches[0].screenX;
            if (touchStartX - touchEndX > 50) {
                nextSlide();
                startAutoSlide();
            } else if (touchEndX - touchStartX > 50) {
                prevSlide();
                startAutoSlide();
            }
        }, { passive: true });
    }

    startAutoSlide();

    // 4. FAQ Accordion Toggle
    var faqItems = document.querySelectorAll('.kn-faq-item');
    faqItems.forEach(function (item) {
        var trigger = item.querySelector('.kn-faq-trigger');
        if (trigger) {
            trigger.addEventListener('click', function () {
                var wasActive = item.classList.contains('active');
                faqItems.forEach(function (other) {
                    other.classList.remove('active');
                });
                if (!wasActive) {
                    item.classList.add('active');
                }
            });
        }
    });

    // 5. Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId && targetId !== '#') {
                var targetElem = document.querySelector(targetId);
                if (targetElem) {
                    e.preventDefault();
                    targetElem.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // 6. Global Doctor Filtering by Condition / Speciality
    window.filterByCondition = function (conditionName, specId, element) {
        if (element) {
            document.querySelectorAll('.kn-spec-card').forEach(function(c) {
                c.classList.remove('active-filter');
            });
            element.classList.add('active-filter');
        }

        var filterStatus = document.getElementById('doctorFilterStatus');
        var filterText = document.getElementById('currentFilterText');
        var cards = document.querySelectorAll('.kn-doctor-card');
        var noDocs = document.getElementById('noDoctorsFound');
        var visibleCount = 0;

        var cleanName = (conditionName || '').toLowerCase().trim();
        var targetSpecId = specId ? String(specId).trim() : '';

        // Also sync the search dropdown if matched
        var specSelect = document.getElementById('homeSearchSpecialization');
        if (specSelect && targetSpecId) {
            specSelect.value = targetSpecId;
        }

        cards.forEach(function (card) {
            var cardSpecId = (card.getAttribute('data-spec-id') || '').trim();
            var cardSpecName = (card.getAttribute('data-spec-name') || '').toLowerCase();
            var cardTags = (card.getAttribute('data-tags') || '').toLowerCase();
            var cardDoctorName = (card.querySelector('.kn-doctor-name')?.textContent || '').toLowerCase();

            var match = false;
            if (targetSpecId && cardSpecId && cardSpecId === targetSpecId) {
                match = true;
            } else if (cleanName && (cardSpecName.includes(cleanName) || cardTags.includes(cleanName) || cardDoctorName.includes(cleanName))) {
                match = true;
            } else if (!cleanName && !targetSpecId) {
                match = true;
            }

            if (match) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (filterStatus && filterText) {
            filterText.textContent = conditionName || 'Selected Condition';
            filterStatus.style.display = 'inline-block';
        }

        if (noDocs) {
            noDocs.style.display = (visibleCount === 0) ? 'block' : 'none';
        }

        // Smoothly scroll down to specialists section
        var specialistsElem = document.getElementById('specialists');
        if (specialistsElem) {
            specialistsElem.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    window.clearDoctorFilter = function () {
        document.querySelectorAll('.kn-spec-card').forEach(function(c) {
            c.classList.remove('active-filter');
        });
        document.querySelectorAll('.kn-doctor-card').forEach(function(card) {
            card.style.display = '';
        });
        var filterStatus = document.getElementById('doctorFilterStatus');
        if (filterStatus) filterStatus.style.display = 'none';
        var noDocs = document.getElementById('noDoctorsFound');
        if (noDocs) noDocs.style.display = 'none';

        var specSelect = document.getElementById('homeSearchSpecialization');
        if (specSelect) specSelect.value = '';
        var locInput = document.getElementById('homeSearchLocation');
        if (locInput) locInput.value = '';
    };

    // 7. Interactive Floating Search Form Handler
    var searchForm = document.getElementById('homeDoctorSearchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var specSelect = document.getElementById('homeSearchSpecialization');
            var locInput = document.getElementById('homeSearchLocation');
            var selectedSpecId = specSelect ? specSelect.value : '';
            var selectedSpecName = (specSelect && specSelect.selectedIndex > 0) ? specSelect.options[specSelect.selectedIndex].text.trim() : '';
            var locVal = locInput ? locInput.value.trim().toLowerCase() : '';

            var cards = document.querySelectorAll('.kn-doctor-card');
            var noDocs = document.getElementById('noDoctorsFound');
            var visibleCount = 0;

            cards.forEach(function (card) {
                var cardSpecId = (card.getAttribute('data-spec-id') || '').trim();
                var cardSpecName = (card.getAttribute('data-spec-name') || '').toLowerCase();
                var cardLocation = (card.getAttribute('data-location') || '').toLowerCase();
                var cardTags = (card.getAttribute('data-tags') || '').toLowerCase();

                var specMatch = true;
                if (selectedSpecId) {
                    specMatch = (cardSpecId === selectedSpecId || cardSpecName.includes(selectedSpecName.toLowerCase()) || cardTags.includes(selectedSpecName.toLowerCase()));
                }

                var locMatch = true;
                if (locVal) {
                    locMatch = (cardLocation.includes(locVal) || cardTags.includes(locVal));
                }

                if (specMatch && locMatch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            var filterStatus = document.getElementById('doctorFilterStatus');
            var filterText = document.getElementById('currentFilterText');
            if (filterStatus && filterText) {
                var label = [];
                if (selectedSpecName) label.push(selectedSpecName);
                if (locVal) label.push('in ' + locVal);
                if (label.length > 0) {
                    filterText.textContent = label.join(' ');
                    filterStatus.style.display = 'inline-block';
                } else {
                    filterStatus.style.display = 'none';
                }
            }

            if (noDocs) {
                noDocs.style.display = (visibleCount === 0) ? 'block' : 'none';
            }

            var specialistsElem = document.getElementById('specialists');
            if (specialistsElem) {
                specialistsElem.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // 8. Auto-apply URL query filters if present on page load
    try {
        var urlParams = new URLSearchParams(window.location.search);
        var qSpec = urlParams.get('specialization');
        var qKey = urlParams.get('keyword');
        if (qSpec) {
            var selectElem = document.getElementById('homeSearchSpecialization');
            var specName = '';
            if (selectElem) {
                selectElem.value = qSpec;
                if (selectElem.selectedIndex > 0) {
                    specName = selectElem.options[selectElem.selectedIndex].text.trim();
                }
            }
            window.filterByCondition(specName, qSpec);
        } else if (qKey) {
            window.filterByCondition(qKey, null);
        }
    } catch (err) {}
});
</script>

{{-- Mobile App Bottom Navigation --}}
<nav class="pt-app-bottom-nav" aria-label="Mobile Navigation">
    <a href="{{ route('home') }}" class="pt-app-bnav-item active">
        <i class="fa-solid fa-house" style="font-size: 17px;"></i>
        <span>Home</span>
    </a>
    <a href="#specialists" class="pt-app-bnav-item">
        <i class="fa-solid fa-user-doctor" style="font-size: 17px;"></i>
        <span>Doctors</span>
    </a>
    <a href="#search-bar" class="pt-app-bnav-item">
        <i class="fa-solid fa-calendar-check" style="font-size: 17px;"></i>
        <span>Book</span>
    </a>
    @auth
        <a href="{{ route('patient.dashboard') }}" class="pt-app-bnav-item">
            <i class="fa-solid fa-circle-user" style="font-size: 17px;"></i>
            <span>Dashboard</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="pt-app-bnav-item">
            <i class="fa-solid fa-right-to-bracket" style="font-size: 17px;"></i>
            <span>Login</span>
        </a>
    @endauth
</nav>
@endsection