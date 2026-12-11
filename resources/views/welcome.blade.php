<!DOCTYPE html>
{{-- Root HTML document configured for English content --}}
<html lang="en">
<head>
    {{-- Character encoding for proper UTF-8 symbol and text rendering --}}
    <meta charset="utf-8">
    {{-- Responsive viewport settings for mobile and desktop scaling --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Browser address bar / mobile theme color matching dark navy background --}}
    <meta name="theme-color" content="#061525">
    {{-- SEO meta description summarizing SATASME Holdings services --}}
    <meta name="description" content="SATASME Holdings creates web, e-commerce, mobile, marketing, graphic and custom software solutions for businesses.">
    {{-- Page title displayed in browser tab and search results --}}
    <title>SATASME Holdings — Empowering Success Through Innovative Solutions</title>
    {{-- Preconnect hints to speed up Google Fonts TLS/DNS handshake --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Load Inter (body) and Space Grotesk (display headings) font families --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           1. CSS CUSTOM PROPERTIES (THEME TOKENS) & GLOBAL BASE STYLES
           ========================================================================== */
        :root {
            --night: #061525;                        /* Primary dark background color */
            --deep: #08265b;                         /* Secondary deep blue surface color */
            --navy: #003875;                         /* Brand navy tone */
            --royal: #174fa6;                        /* Brand royal blue accent */
            --electric: #087ce2;                     /* Bright electric blue for buttons/accents */
            --cyan: #00c8e8;                         /* Highlight cyan glow accent */
            --pale: #f1f7ff;                         /* Light blue-tinted section surface */
            --white: #fff;                           /* Pure white color token */
            --ink: #14243b;                          /* Dark text color on light backgrounds */
            --muted: #aabbd0;                        /* Muted slate text color */
            --line: #ffffff20;                       /* Translucent border divider color */
            --display: 'Space Grotesk', sans-serif;   /* Display font stack for headings */
            --body: 'Inter', sans-serif;             /* Body font stack for UI and copy */
        }

        /* Apply border-box sizing to every element so padding/borders stay inside widths */
        * {
            box-sizing: border-box;
        }

        /* Enable smooth anchor scrolling with top offset to clear the fixed header */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 82px;
            overflow-x: clip;
        }

        /* Base body reset, dark canvas, white foreground, and crisp font smoothing */
        body {
            margin: 0;
            width: 100%;
            overflow-x: clip;
            background: var(--night);
            color: white;
            font-family: var(--body);
            -webkit-font-smoothing: antialiased;
        }

        /* Ensure form controls and buttons inherit the body font rather than browser defaults */
        body,
        button,
        input,
        textarea {
            font-family: var(--body);
        }

        /* Inherit parent text color and remove default link underlines */
        a {
            color: inherit;
            text-decoration: none;
        }

        /* Inherit parent text color on buttons */
        button {
            color: inherit;
        }

        /* Centered max-width layout wrapper with horizontal gutter */
        .container {
            width: min(1370px, calc(100% - 64px));
            margin-inline: auto;
        }

        /* Standard vertical section spacing and positioning context */
        .section {
            position: relative;
            padding: 108px 0;
        }

        /* Centered uppercase eyebrow label above section headings */
        .section-kicker {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            color: var(--cyan);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .2em;
            font-weight: 700;
        }

        /* Decorative fading horizontal lines flanking the section kicker */
        .section-kicker:before,
        .section-kicker:after {
            content: '';
            width: 38px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--cyan));
        }

        /* Mirror the trailing kicker line so it fades outward to the right */
        .section-kicker:after {
            transform: rotate(180deg);
        }

        /* Responsive display title shared across major sections */
        .section-title {
            font: 700 clamp(36px, 5vw, 60px)/1.02 var(--display);
            letter-spacing: -.065em;
            text-align: center;
            margin: 12px 0;
            color: #fff;
        }

        /* Gradient-clipped highlight span inside section titles */
        .section-title span {
            background: linear-gradient(95deg, #9cdcfa 4%, #9cceee 48%, var(--cyan));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Centered introductory paragraph beneath section titles */
        .section-lead {
            text-align: center;
            color: #c4d2e2;
            font-size: 15px;
            line-height: 1.75;
            max-width: 720px;
            margin: 0 auto;
        }

        /* ==========================================================================
           2. FIXED SITE HEADER & NAVIGATION BAR
           ========================================================================== */
        /* Glassmorphic fixed top bar spanning full viewport width */
        .site-header {
            position: fixed;
            z-index: 50;
            inset: 0 0 auto;
            height: 78px;
            border-bottom: 1px solid #ffffff17;
            background: linear-gradient(180deg, #04101dd9, #06152570);
            backdrop-filter: blur(12px);
            transition: background .25s, border-color .25s, box-shadow .25s;
        }

        /* Darker solid backdrop and cyan border glow once user scrolls down */
        .site-header.scrolled {
            background: #061525f2;
            border-color: #00c8e833;
            box-shadow: 0 10px 34px #02091388;
        }

        /* Flex container inside the header aligning logo, nav links, and CTA */
        .nav {
            height: 100%;
            display: flex;
            align-items: center;
            gap: 25px;
        }

        /* Fixed-width brand logo slot */
        .brand {
            display: flex;
            align-items: center;
            flex: 0 0 205px;
            height: 100%;
            overflow: hidden;
        }

        /* Constrain and left-align the company logo image */
        .brand img {
            display: block;
            width: 174px;
            max-height: 60px;
            object-fit: contain;
            object-position: left center;
        }

        /* Primary pill-shaped CTA button used in header, hero, and contact form */
        .inquiry-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            border: 1px solid #bdeaff;
            border-radius: 999px;
            padding: 11px 16px;
            background: linear-gradient(120deg, #0879e7, #0752bd);
            color: white;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 0 18px #008dff38, inset 0 1px 0 #ffffff77;
            transition: transform .22s, box-shadow .22s, border-color .22s;
        }

        .nav > .inquiry-btn {
            margin-left: auto;
        }

        /* Subtle lift and brighter cyan glow when hovering pill buttons */
        .inquiry-btn:hover {
            transform: translateY(-2px);
            border-color: var(--cyan);
            box-shadow: 0 0 26px #00bfff67, inset 0 1px 0 #fff;
        }

        /* Standard icon sizing inside pill buttons */
        .inquiry-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Circular translucent badge holding the directional arrow icon */
        .inquiry-arrow {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #ffffff21;
        }

        /* Arrow SVG sizing inside the circular badge */
        .inquiry-arrow svg {
            width: 14px;
        }

        /* ==========================================================================
           3. HERO SECTION & VIDEO BACKDROP
           ========================================================================== */
        /* Full-viewport-height hero stage with isolated stacking context */
        .hero {
            height: 100svh;
            min-height: 680px;
            max-height: 1080px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: #041020;
            isolation: isolate;
        }

        /* Full-bleed layers for video backdrop, dark gradient scrim, and tech lines */
        .hero-backdrop,
        .hero-overlay,
        .hero-lines {
            position: absolute;
            inset: 0;
        }

        /* Full-cover background video with smooth fade and subtle zoom transition */
        .hero-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .7;
            transform: scale(1.03);
            transition: opacity .85s, transform 9s;
        }

        /* Dimmed transition state if hero video source swaps */
        .hero-video.is-changing {
            opacity: .08;
        }

        /* Directional dark-blue gradient overlay ensuring legible foreground text */
        .hero-overlay {
            background:
                linear-gradient(90deg, rgba(3, 12, 25, .94) 1%, rgba(3, 17, 39, .82) 37%, rgba(5, 25, 53, .46) 76%, rgba(3, 18, 43, .3)),
                linear-gradient(0deg, #061525d9 0%, transparent 29%, #0615255c 100%);
        }

        /* Diagonal accent light beams masked across the left side of the hero */
        .hero-lines {
            opacity: .35;
            background:
                linear-gradient(128deg, transparent 0 8%, #008aff 8.08%, transparent 8.35%),
                linear-gradient(128deg, transparent 0 12%, #00c8e833 12.05%, transparent 12.18%);
            mask-image: linear-gradient(90deg, #000, transparent 54%);
            pointer-events: none;
        }

        /* Foreground container holding hero overline, headline, copy, and buttons */
        .hero-content {
            position: relative;
            z-index: 2;
            padding-top: 70px;
            max-width: 1370px;
        }

        /* Uppercase company name bar with entrance animation */
        .hero-overline {
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: .17em;
            color: #d9ebff;
            font-size: 11px;
            font-weight: 700;
            animation: rise .7s both;
        }

        /* Glowing cyan status indicator dot beside company overline */
        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--cyan);
            box-shadow: 0 0 12px var(--cyan);
        }

        /* Oversized hero display headline ("OUR PORTFOLIO") */
        .hero h1 {
            font: 700 clamp(70px, 10.6vw, 154px)/.82 var(--display);
            letter-spacing: -.085em;
            margin: 31px 0 26px;
            max-width: 900px;
            animation: rise .85s .08s both;
        }

        /* First headline line rendered in crisp solid white */
        .hero h1 .word-white {
            display: block;
            color: white;
        }

        /* Second headline line rendered with electric-to-cyan gradient text */
        .hero h1 .word-blue {
            display: block;
            background: linear-gradient(93deg, #087cde 2%, #00c8e8 56%, #8be9ff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Hero supporting paragraph with staggered rise animation */
        .hero-copy {
            font-size: clamp(14px, 1.3vw, 17px);
            line-height: 1.75;
            color: #ecf5ff;
            max-width: 535px;
            margin: 0 0 26px;
            animation: rise .85s .17s both;
        }

        /* Horizontal button group below hero description */
        .hero-actions {
            display: flex;
            align-items: center;
            gap: 13px;
            animation: rise .85s .25s both;
        }

        /* Larger padding and font size for buttons inside the hero action row */
        .hero-actions .inquiry-btn {
            padding: 14px 20px;
            font-size: 14px;
        }

        /* High-contrast cyan primary CTA style ("Explore Our Work") */
        .hero-cta {
            background: linear-gradient(110deg, #00c8e8, #087ce2);
            border-color: #5ce9ff;
            color: #041528;
        }

        /* Stronger cyan outer glow on hero CTA hover */
        .hero-cta:hover {
            box-shadow: 0 0 32px #00c8e87a;
        }

        /* Bottom-centered scroll prompt linking down to Services */
        .scroll-cue {
            position: absolute;
            z-index: 3;
            left: 50%;
            bottom: 26px;
            transform: translateX(-50%);
            display: grid;
            justify-items: center;
            gap: 8px;
            color: #e2efff;
            font-size: 10px;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        /* Mouse outline icon for the scroll indicator */
        .scroll-mouse {
            width: 19px;
            height: 32px;
            border: 1px solid #d8ebff;
            border-radius: 12px;
            display: grid;
            place-items: start center;
            padding-top: 5px;
        }

        /* Animated scroll wheel line inside the mouse outline */
        .scroll-mouse:after {
            content: '';
            height: 6px;
            width: 2px;
            background: var(--cyan);
            border-radius: 2px;
            animation: scroll 1.5s infinite;
        }

        /* Hero slider arrow controls (reserved styling if hero slides are present) */
        .hero-arrow {
            position: absolute;
            z-index: 4;
            top: 51%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #06152580;
            border: 1px solid #e4f3ff9c;
            color: white;
            cursor: pointer;
            transition: .2s;
        }

        /* Hero arrow hover highlight */
        .hero-arrow:hover {
            background: #087ce2;
            border-color: var(--cyan);
            box-shadow: 0 0 20px #00c8e869;
        }

        /* Icon sizing inside hero arrow buttons */
        .hero-arrow svg {
            width: 18px;
        }

        /* Left offset for previous hero arrow */
        .hero-arrow.prev {
            left: 24px;
        }

        /* Right offset for next hero arrow */
        .hero-arrow.next {
            right: 24px;
        }

        /* Bottom-right pagination container for hero slides */
        .hero-pagination {
            position: absolute;
            z-index: 4;
            right: 38px;
            bottom: 34px;
            display: flex;
            gap: 8px;
        }

        /* Hero slide indicator dot */
        .hero-dot {
            width: 9px;
            height: 9px;
            padding: 0;
            border-radius: 20px;
            border: 0;
            background: #ffffff63;
            cursor: pointer;
            transition: .3s;
        }

        /* Expanded active pill dot */
        .hero-dot[aria-current=true] {
            width: 28px;
            background: var(--cyan);
            box-shadow: 0 0 12px #00c8e8;
        }

        /* Bottom-left numeric slide counter */
        .hero-index {
            position: absolute;
            z-index: 3;
            left: max(32px, calc((100% - 1370px)/2));
            bottom: 36px;
            color: #d8e9fa;
            font: 500 11px var(--display);
            letter-spacing: .1em;
        }

        /* Highlighted active slide index number */
        .hero-index strong {
            color: var(--cyan);
            font-size: 14px;
        }

        /* Static fallback background layer (shown when video is disabled/reduced motion) */
        .hero-video-fallback {
            display: none;
        }

        /* ==========================================================================
           4. SERVICES SECTION ("WHAT WE OFFER")
           ========================================================================== */
        /* Radial-lit dark navy services band with glowing top cyan divider */
        .services {
            background: radial-gradient(ellipse at 50% 0%, #0c3d7e 0, #071b39 52%, #061525 100%);
            padding: 27px 0 72px;
            border-top: 1px solid #00c8e89a;
            box-shadow: 0 -4px 24px #007ce42d;
        }

        /* Slightly tighter title scale for the services heading */
        .services .section-title {
            font-size: clamp(34px, 4vw, 50px);
            margin: 8px 0 4px;
        }

        /* Base grid layout for service cards (overridden to 3x2 below) */
        .service-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 14px;
            margin-top: 27px;
        }

        /* Individual service card frame with cyan border and subtle inner glow */
        .service-card {
            min-height: 150px;
            border: 1px solid #00b8f0;
            border-radius: 15px;
            background: linear-gradient(150deg, #09295aeb, #04152fd9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 15px 9px;
            box-shadow: inset 0 0 18px #0985e91c, 0 0 12px #00aaff17;
            transition: transform .25s, border-color .25s, box-shadow .25s;
        }

        /* Lift and brighten card border/shadow on hover */
        .service-card:hover {
            transform: translateY(-5px);
            border-color: #63f2ff;
            box-shadow: inset 0 0 22px #0985e933, 0 0 25px #00c8e858;
        }

        /* Service icon wrapper */
        .service-icon {
            width: 27px;
            height: 27px;
            color: #c9f7ff;
            margin-bottom: 10px;
        }

        /* Fill icon wrapper with SVG graphic */
        .service-icon svg {
            width: 100%;
            height: 100%;
        }

        /* Service card heading */
        .service-card h3 {
            font: 600 12px/1.4 var(--display);
            margin: 0;
            color: white;
        }

        /* Service card summary copy */
        .service-card p {
            font: 400 9px/1.5 var(--body);
            color: #aac5e0;
            margin: 6px 0 0;
        }

        /* ==========================================================================
           5. PROJECTS / WEB DESIGN PORTFOLIOS SECTION
           ========================================================================== */
        /* Dark radial-gradient section showcasing portfolio items */
        .projects {
            padding: 82px 0 90px;
            background: radial-gradient(ellipse at 52% 22%, #0d3270 0, #071a39 61%, #061525 100%);
        }

        /* Spacing beneath section header blocks */
        .section-head {
            margin-bottom: 31px;
        }

        /* Tighter top spacing on section title inside section-head */
        .section-head .section-title {
            margin-top: 9px;
        }

        /* Right-aligned carousel prev/next arrow container */
        .project-controls {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin: -5px 0 14px;
        }

        /* Circular glass control button for carousels */
        .circle-control {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #d5e8ffbd;
            background: #061525a6;
            color: white;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: .2s;
        }

        /* Cyan accent glow when hovering carousel arrows */
        .circle-control:hover {
            color: var(--cyan);
            border-color: var(--cyan);
            box-shadow: 0 0 15px #00c8e83f;
        }

        /* Arrow icon sizing inside circular controls */
        .circle-control svg {
            width: 16px;
        }

        /* Horizontal snap-scrolling testimonial carousel */
        .testimonial-track {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 40px)/3);
            gap: 20px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            padding: 2px 2px 12px;
        }

        /* Hide the native WebKit scrollbar on the testimonial carousel */
        .testimonial-track::-webkit-scrollbar {
            display: none;
        }

        /* Base portfolio preview card */
        .project-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #4175b9;
            border-radius: 15px;
            background: #08265b;
            box-shadow: 0 14px 30px #0005;
            transition: border-color .28s, box-shadow .28s;
        }

        /* Card elevation and cyan border glow on hover */
        .project-card:hover {
            border-color: var(--cyan);
            box-shadow: 0 0 25px #00a9e63b;
        }

        /* Project preview image */
        .project-card img {
            display: block;
        }

        /* Project title, description, and category */
        .project-label {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        /* Project title text */
        .project-label strong {
            display: block;
            font: 600 14px var(--display);
            color: #fff;
        }

        /* Project short subtitle */
        .project-label small {
            display: block;
            color: #d4e5ff;
            font-size: 11px;
            margin-top: 4px;
        }

        /* Category pill tag on the right side of the project label */
        .project-label .project-chip {
            border-radius: 999px;
            background: #0869c8e8;
            color: white;
            padding: 7px 10px;
            font-size: 10px;
            font-weight: 600;
        }

        /* Full-card invisible link overlay opening the full-size project image */
        .project-view {
            position: absolute;
            z-index: 3;
            inset: 0;
            display: block;
        }

        /* Keyboard focus ring for accessibility when tabbing through project cards */
        .project-view:focus-visible {
            outline: 3px solid var(--cyan);
            outline-offset: -4px;
            border-radius: 14px;
        }

        /* Centered pagination dot strip under Projects and Testimonials */
        .project-dots,
        .testimonial-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 17px 0 0;
        }

        /* Inactive carousel pagination dot */
        .project-dot,
        .testimonial-dot {
            width: 9px;
            height: 9px;
            border: 0;
            border-radius: 50%;
            padding: 0;
            background: #5b7190;
            cursor: pointer;
            transition: .2s;
        }

        /* Elongated glowing cyan pill for the active carousel page dot */
        .project-dot.active,
        .testimonial-dot.active {
            width: 25px;
            border-radius: 8px;
            background: var(--cyan);
            box-shadow: 0 0 10px #00c8e888;
        }

        /* Footnote disclaimer beneath the portfolio carousel */
        .projects-foot {
            text-align: center;
            margin-top: 20px;
            color: #9bb4cf;
            font-size: 11px;
        }

        /* ==========================================================================
           6. ABOUT US SECTION (LIGHT CONTRAST BAND)
           ========================================================================== */
        /* Light background section creating visual contrast with dark bands */
        .about {
            background: #f3f7fd;
            color: var(--ink);
            overflow: hidden;
        }

        /* Angled soft-blue decorative polygon behind the left column */
        .about:before {
            content: '';
            position: absolute;
            inset: 0 auto 0 0;
            width: 38%;
            background: linear-gradient(135deg, #dbeaff, #f3f7fd 76%);
            clip-path: polygon(0 0, 100% 0, 71% 100%, 0 100%);
        }

        /* Two-column asymmetric layout for company photo and narrative copy */
        .about-layout {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr);
            align-items: center;
            gap: 70px;
        }

        /* Image frame wrapper with padding to accommodate decorative offset border */
        .about-image-wrap {
            position: relative;
            padding: 0 26px 26px 0;
        }

        /* Glowing cyan accent outline positioned behind the bottom-right corner */
        .about-image-wrap:after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 66%;
            height: 69%;
            border: 1px solid var(--cyan);
            border-radius: 20px;
            box-shadow: 0 0 26px #00aeef3b;
        }

        /* Rounded team/office photograph with soft elevation shadow */
        .about-image {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 440px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 25px 50px #08265b2a;
        }

        /* Floating "9+ Years of experience" badge overlapping top-right photo edge */
        .experience-badge {
            position: absolute;
            z-index: 2;
            right: -18px;
            top: 26px;
            padding: 17px 19px;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, var(--navy), var(--royal));
            box-shadow: 0 14px 28px #08265b45;
        }

        /* Large numeral inside the experience badge */
        .experience-badge strong {
            display: block;
            font: 700 27px var(--display);
        }

        /* Subtitle inside the experience badge */
        .experience-badge span {
            font-size: 10px;
            color: #dceaff;
        }

        /* Left-align kicker label inside About section */
        .about-copy .section-kicker {
            justify-content: flex-start;
        }

        /* Hide the right-side kicker line when left-aligned */
        .about-copy .section-kicker:after {
            display: none;
        }

        /* Left-aligned dark-ink About section heading */
        .about-copy .section-title {
            text-align: left;
            color: var(--ink);
            font-size: clamp(36px, 4.5vw, 58px);
        }

        /* Deeper blue-to-cyan gradient highlight readable on light background */
        .about-copy .section-title span {
            background: linear-gradient(90deg, #174fa6, #00a9d5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* About body copy styling */
        .about-copy p {
            font-size: 14px;
            line-height: 1.85;
            color: #536177;
        }

        /* Two-column grid for Vision and Mission cards */
        .about-values {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 22px;
        }

        /* White card holding a Vision or Mission statement */
        .value-card {
            padding: 16px;
            border: 1px solid #dbe7f5;
            border-radius: 12px;
            background: #fff;
        }

        /* Uppercase blue label inside Vision/Mission cards */
        .value-card small {
            display: block;
            text-transform: uppercase;
            letter-spacing: .13em;
            color: #1689c6;
            font-size: 9px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        /* Bold headline inside Vision/Mission cards */
        .value-card strong {
            font: 600 14px var(--display);
            color: #102e61;
        }

        /* ==========================================================================
           7. CLIENT TESTIMONIALS CAROUSEL SECTION
           ========================================================================== */
        /* Dark vertical gradient background for client feedback section */
        .testimonials {
            background: linear-gradient(180deg, #061525, #071c3c);
        }

        /* Desktop testimonial cards use three columns */
        .testimonial-track {
            grid-auto-columns: calc((100% - 40px)/3);
        }

        /* Individual client quote card */
        .testimonial-card {
            scroll-snap-align: start;
            padding: 26px;
            border: 1px solid #4d78a9;
            border-radius: 16px;
            background: linear-gradient(145deg, #0c2d5c, #071a38);
            min-height: 258px;
            box-shadow: inset 0 0 24px #007ad81c;
        }

        /* Oversized cyan opening quotation mark */
        .quote-mark {
            font: 700 38px/1 var(--display);
            color: var(--cyan);
        }

        /* Client quote paragraph */
        .testimonial-card p {
            color: #e0ebf8;
            font-size: 13px;
            line-height: 1.8;
            margin: 12px 0 24px;
        }

        /* Client attribution footer separated by subtle hairline */
        .client {
            display: flex;
            align-items: center;
            gap: 11px;
            border-top: 1px solid #ffffff1c;
            padding-top: 16px;
        }

        /* Circular initials avatar badge */
        .client-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00c8e8, #1767c9);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            color: #04172d;
        }

        /* Client organization name */
        .client strong {
            display: block;
            font: 600 12px var(--display);
            color: white;
        }

        /* Client representative role/title */
        .client small {
            display: block;
            color: #9fb6d1;
            font-size: 10px;
            margin-top: 3px;
        }

        /* ==========================================================================
           8. CONTACT SECTION, DETAILS CARD & INQUIRY FORM
           ========================================================================== */
        /* Soft light-blue contact section background */
        .contact {
            background: #eff5fc;
            color: var(--ink);
            padding: 90px 0;
        }

        /* Dark ink title for the light contact section */
        .contact-head .section-title {
            color: var(--ink);
        }

        /* Muted slate lead text for the light contact section */
        .contact-head .section-lead {
            color: #59677d;
        }

        /* Asymmetric two-column grid pairing contact info card with inquiry form */
        .contact-grid {
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
            gap: 26px;
            margin-top: 38px;
        }

        /* Dark navy contact details sidebar card */
        .contact-details {
            padding: 28px;
            border-radius: 18px;
            background: linear-gradient(145deg, #071a3a, #0a3d81);
            color: white;
            box-shadow: 0 18px 38px #08265b26;
        }

        /* Contact details heading */
        .contact-details h3 {
            font: 600 21px var(--display);
            margin: 0 0 8px;
        }

        /* Company name and physical address paragraph */
        .contact-details > p {
            color: #bfd0e5;
            line-height: 1.7;
            font-size: 13px;
            margin: 0 0 25px;
        }

        /* Individual contact channel row (Phone, Email, WhatsApp) */
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px 0;
            border-top: 1px solid #ffffff1b;
        }

        /* Rounded square icon container for each contact channel */
        .contact-item-icon {
            flex: 0 0 36px;
            height: 36px;
            border-radius: 10px;
            background: #00b7e51b;
            color: var(--cyan);
            display: grid;
            place-items: center;
        }

        /* Contact icon SVG width */
        .contact-item-icon svg {
            width: 18px;
        }

        /* Uppercase channel label (Phone / Email / WhatsApp) */
        .contact-item small {
            display: block;
            color: #98b1ce;
            text-transform: uppercase;
            letter-spacing: .11em;
            font-size: 9px;
            margin: 1px 0 5px;
        }

        /* Contact link/address text styling */
        .contact-item a,
        .contact-item address {
            font-size: 13px;
            line-height: 1.65;
            color: white;
            font-style: normal;
            overflow-wrap: anywhere;
        }

        /* Full-width WhatsApp button inside contact sidebar */
        .whatsapp-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 18px;
            padding: 13px;
            border-radius: 11px;
            color: #fff;
            background: #087ce2;
            border: 1px solid #54dfff;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        /* Hover highlight for WhatsApp button */
        .whatsapp-cta:hover {
            background: #0593c7;
            box-shadow: 0 0 19px #00c8e863;
        }

        /* Base icon sizing inside WhatsApp CTA */
        .whatsapp-cta svg {
            width: 19px;
        }

        /* White elevated inquiry form card */
        .inquiry-form {
            padding: 30px;
            border: 1px solid #dbe5f0;
            border-radius: 18px;
            background: white;
            box-shadow: 0 16px 40px #173a600d;
        }

        /* Inquiry form heading */
        .inquiry-form h3 {
            font: 600 21px var(--display);
            color: #102e61;
            margin: 0 0 6px;
        }

        /* Inquiry form subtitle */
        .inquiry-form > p {
            color: #738097;
            font-size: 12px;
            margin: 0 0 22px;
        }

        /* Two-column input field grid */
        .form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 15px;
        }

        /* Label + input vertical stack */
        .field {
            display: grid;
            gap: 7px;
        }

        /* Full-width field spanning both columns */
        .field.full {
            grid-column: 1/-1;
        }

        /* Input label styling */
        .field label {
            font-size: 11px;
            font-weight: 700;
            color: #33445d;
        }

        /* Form text input and textarea appearance */
        .field input,
        .field textarea {
            width: 100%;
            min-width: 0;
            border: 1px solid #d8e1ed;
            border-radius: 9px;
            padding: 12px 13px;
            color: #172a43;
            background: #fbfdff;
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        /* Accessible focus ring on active form inputs */
        .field input:focus,
        .field textarea:focus {
            border-color: #1689d2;
            box-shadow: 0 0 0 3px #1695e21b;
        }

        /* Vertical resizing and minimum height for message box */
        .field textarea {
            min-height: 112px;
            resize: vertical;
        }

        /* Muted placeholder text color */
        .field input::placeholder,
        .field textarea::placeholder {
            color: #9aa7b8;
        }

        /* Submit button alignment row */
        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 17px;
            flex-wrap: wrap;
        }

        /* Remove default button border and show pointer cursor */
        .form-submit {
            border: 0;
            cursor: pointer;
        }

        /* Hidden status alert box revealed after form submission or validation error */
        .form-status {
            display: none;
            padding: 11px 13px;
            margin: 15px 0 0;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Reveal status banner when active */
        .form-status.show {
            display: block;
        }

        /* Green success alert palette */
        .form-status.success {
            color: #075c46;
            background: #e4f8f1;
        }

        /* Red error alert palette */
        .form-status.error {
            color: #8a2430;
            background: #fff0f1;
        }

        /* Blue informational alert palette (used for mailto fallback notice) */
        .form-status.info {
            color: #17427d;
            background: #edf5ff;
        }

        /* ==========================================================================
           9. FOOTER, FLOATING WHATSAPP BUTTON & SCROLL REVEAL ANIMATIONS
           ========================================================================== */
        /* Dark footer bar with subtle cyan top border */
        .footer {
            background: #040e1b;
            border-top: 1px solid #00c8e82b;
            padding: 28px 0;
        }

        /* Single-row footer flex layout */
        .footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        /* Footer logo sizing */
        .footer-logo {
            width: 150px;
            max-height: 56px;
            object-fit: contain;
            object-position: left;
        }

        /* Copyright notice text */
        .footer-note {
            font-size: 11px;
            color: #91a7be;
        }

        /* Horizontal footer navigation link list */
        .footer-links {
            display: flex;
            gap: 20px;
        }

        /* Footer anchor text styling */
        .footer-links a {
            font-size: 11px;
            color: #c7d5e4;
            transition: color .2s;
        }

        /* Highlight footer links in cyan on hover */
        .footer-links a:hover {
            color: var(--cyan);
        }

        /* Fixed bottom-right circular WhatsApp quick-chat button */
        .floating-whatsapp {
            position: fixed;
            z-index: 45;
            right: 20px;
            bottom: 20px;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            background: #087ce2;
            border: 1px solid #7deeff;
            box-shadow: 0 8px 24px #001b3f85, 0 0 20px #00c8e848;
            transition: transform .2s;
        }

        /* Lift and scale floating button slightly on hover */
        .floating-whatsapp:hover {
            transform: translateY(-3px) scale(1.04);
        }

        /* WhatsApp icon sizing inside floating button */
        .floating-whatsapp svg {
            width: 24px;
        }

        /* Initial hidden/offset state for elements animated in on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1);
        }

        /* Final visible state toggled by IntersectionObserver */
        .reveal.visible {
            opacity: 1;
            transform: none;
        }

        /* Staggered transition delay for the second card in grids/tracks */
        .service-card:nth-child(2),
        .project-card:nth-child(2),
        .testimonial-card:nth-child(2) {
            transition-delay: .06s;
        }

        /* Staggered transition delay for the third card in grids/tracks */
        .service-card:nth-child(3),
        .project-card:nth-child(3),
        .testimonial-card:nth-child(3) {
            transition-delay: .12s;
        }

        /* Keyframes for hero entrance fade-up */
        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Keyframes for mouse wheel pulse animation */
        @keyframes scroll {
            0% {
                transform: translateY(0);
                opacity: 0;
            }
            35% {
                opacity: 1;
            }
            100% {
                transform: translateY(10px);
                opacity: 0;
            }
        }

        /* ==========================================================================
           10. RESPONSIVE BREAKPOINTS (TABLET, MOBILE & REDUCED MOTION)
           ========================================================================== */
        /* Tablet breakpoint (<= 1100px): 2-column carousels, 4-column base services */
        @media(max-width:1100px) {
            .container {
                width: calc(100% - 48px);
            }
            .brand {
                flex-basis: 170px;
            }
            .brand img {
                width: 150px;
            }
            .service-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .testimonial-track {
                grid-auto-columns: calc((100% - 20px)/2);
            }
            .about-layout {
                gap: 45px;
            }
        }

        /* Mobile breakpoint (<= 760px): collapsible nav drawer and single-column layouts */
        @media(max-width:760px) {
            .container {
                width: calc(100% - 36px);
            }
            .site-header {
                height: 70px;
            }
            .brand {
                flex-basis: auto;
            }
            .brand img {
                width: 145px;
                max-height: 54px;
            }
            .hero {
                min-height: 670px;
                height: 93svh;
            }
            .hero-video {
                display: block;
            }
            .hero-video-fallback {
                display: block;
                position: absolute;
                inset: 0;
                background-size: cover;
                background-position: center;
                opacity: .7;
                transition: opacity .8s;
            }
            .hero-overlay {
                background:
                    linear-gradient(90deg, #041020e8, #041020a8 80%),
                    linear-gradient(0deg, #061525ed, transparent 55%);
            }
            .hero-content {
                padding-top: 54px;
            }
            .hero h1 {
                font-size: clamp(60px, 15vw, 100px);
                margin: 25px 0 20px;
            }
            .hero-copy {
                font-size: 14px;
                max-width: 470px;
            }
            .hero-arrow {
                width: 36px;
                height: 36px;
                top: auto;
                bottom: 19px;
                transform: none;
            }
            .hero-arrow.prev {
                left: 18px;
            }
            .hero-arrow.next {
                right: 18px;
            }
            .hero-pagination {
                right: 50%;
                transform: translateX(50%);
                bottom: 34px;
            }
            .hero-index {
                left: 20px;
                bottom: 34px;
            }
            .scroll-cue {
                display: none;
            }
            .services {
                padding: 32px 0 53px;
            }
            .service-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-top: 22px;
            }
            .service-card {
                min-height: 111px;
            }
            .projects {
                padding: 68px 0;
            }
            .testimonial-track {
                grid-auto-columns: 86%;
                gap: 14px;
            }
            .about {
                padding: 75px 0;
            }
            .about:before {
                width: 100%;
                height: 36%;
                clip-path: none;
            }
            .about-layout {
                grid-template-columns: 1fr;
                gap: 36px;
            }
            .about-image-wrap {
                max-width: 520px;
                padding-right: 15px;
                padding-bottom: 15px;
            }
            .about-image {
                height: 320px;
            }
            .experience-badge {
                right: -3px;
            }
            .about-copy .section-title {
                text-align: left;
            }
            .testimonials {
                padding: 75px 0;
            }
            .contact {
                padding: 70px 0;
            }
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            .contact-details,
            .inquiry-form {
                padding: 23px;
            }
            .footer-row {
                flex-wrap: wrap;
            }
            .footer-links {
                order: 3;
                width: 100%;
                flex-wrap: wrap;
            }
            .footer-logo {
                width: 135px;
            }
            .floating-whatsapp {
                width: 49px;
                height: 49px;
                right: 14px;
                bottom: 14px;
            }
        }

        /* Small mobile breakpoint (<= 430px): compact typography and stacked form inputs */
        @media(max-width:430px) {
            .container {
                width: calc(100% - 30px);
            }
            .hero {
                min-height: 630px;
            }
            .hero h1 {
                font-size: clamp(55px, 15.5vw, 70px);
            }
            .hero-overline {
                font-size: 9px;
            }
            .hero-actions {
                gap: 9px;
                flex-wrap: wrap;
            }
            .hero-actions .inquiry-btn {
                padding: 12px 14px;
                font-size: 12px;
            }
            .hero-cta {
                padding: 13px 15px;
                font-size: 12px;
            }
            .hero-index {
                font-size: 9px;
            }
            .section {
                padding: 75px 0;
            }
            .services {
                padding: 31px 0 49px;
            }
            .services .section-title {
                font-size: 34px;
            }
            .service-card {
                padding: 12px 7px;
            }
            .service-card h3 {
                font-size: 11px;
            }
            .about-values {
                grid-template-columns: 1fr;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .field.full {
                grid-column: auto;
            }
            .footer-links {
                gap: 13px;
            }
            .footer-links a {
                font-size: 10px;
            }
        }

        /* Accessibility rule: disable animations/videos and show static hero image when reduced motion is requested */
        @media(prefers-reduced-motion:reduce) {
            *,
            *:before,
            *:after {
                scroll-behavior: auto!important;
                animation-duration: .01ms!important;
                animation-iteration-count: 1!important;
                transition-duration: .01ms!important;
            }
            .reveal {
                opacity: 1;
                transform: none;
            }
            .hero-video {
                display: block;
            }
            .hero-video-fallback {
                display: block;
                position: absolute;
                inset: 0;
                
            }
        }

        /* ==========================================================================
           11. SECTION OVERRIDES & VISUAL REFINEMENTS (ORDER-PRESERVED)
           ========================================================================== */
        /* Arrange the 6 service cards into a balanced 3x2 grid on desktop */
        .service-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-template-rows: repeat(2, minmax(165px, auto));
            gap: 18px;
        }

        /* Increase base service card height for the 3x2 grid */
        .service-card {
            min-height: 165px;
        }

        /* Rearrange services into a 2x3 grid on mobile viewports */
        @media(max-width:760px) {
            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                grid-template-rows: repeat(3, minmax(150px, auto));
                gap: 12px;
            }
            .service-card {
                min-height: 150px;
            }
        }

        /* Apply official WhatsApp green (#25D366) to the WhatsApp contact icon badge */
        .contact-item:has(a[href^="https://wa.me/"]) .contact-item-icon {
            background: #25D366;
            color: #fff;
        }

        /* Style WhatsApp CTA SVG icon as a circular green badge */
        .whatsapp-cta svg {
            width: 22px;
            height: 22px;
            padding: 2px;
            border-radius: 50%;
            background: #25D366;
            color: #fff;
        }

        /* Use WhatsApp green for the floating quick-chat button */
        .floating-whatsapp {
            background: #25D366;
            border-color: #b7ffd0;
            box-shadow: 0 8px 24px #001b3f85, 0 0 20px #25D36670;
        }

        /* Expand service row height to accommodate top header photography */
        .service-grid {
            grid-template-rows: repeat(2, minmax(225px, auto));
        }

        /* Top-aligned service card layout with clipped header photo */
        .service-card {
            position: relative;
            min-height: 225px;
            overflow: hidden;
            justify-content: flex-start;
            padding: 0 14px 15px;
        }

        /* Full-bleed service card top photo strip */
        .service-photo {
            position: relative;
            width: calc(100% + 28px);
            height: 105px;
            margin: 0 -14px 17px;
            overflow: hidden;
        }

        /* Subtle bottom gradient transition on service photos */
        .service-photo:after {
            content: '';
            position: absolute;
            inset: 35% 0 0;
            background: linear-gradient(transparent, #0615256b);
            pointer-events: none;
        }

        /* Cover-fit service photo with smooth hover zoom */
        .service-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        /* Zoom service photo slightly when hovering its card */
        .service-card:hover .service-photo img {
            transform: scale(1.06);
        }

        /* Circular cyan-bordered icon badge overlapping the photo bottom-right edge */
        .service-card .service-icon {
            position: absolute;
            z-index: 2;
            top: 83px;
            right: 13px;
            width: 34px;
            height: 34px;
            margin: 0;
            padding: 7px;
            border: 1px solid #00c8e8;
            border-radius: 50%;
            background: #061525;
            color: #c9f7ff;
            box-shadow: 0 0 14px #00c8e84d;
        }

        /* Refined service card heading scale */
        .service-card h3 {
            font-size: 14px;
            line-height: 1.35;
        }

        /* Refined service card description text scale */
        .service-card p {
            font-size: 10px;
            line-height: 1.5;
            margin: 6px 0 0;
        }

        /* Mobile row sizing for photo-enabled service cards */
        @media(max-width:760px) {
            .service-grid {
                grid-template-rows: repeat(3, minmax(225px, auto));
            }
            .service-card {
                min-height: 225px;
            }
        }

        /* Full-width project showcases with a large title panel above each image */
        .projects .project-track {
            display: grid;
            grid-auto-flow: row;
            grid-template-columns: minmax(0, 1fr);
            grid-auto-rows: auto;
            gap: 20px;
            width: 100%;
            max-width: 100%;
            margin-left: 0;
            padding: 2px;
            overflow: visible;
        }

        .projects .project-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: auto;
            min-height: 100vh;
            min-height: 100svh;
            border-radius: 12px;
        }

        .projects .project-card img {
            flex: 0 0 auto;
            width: 100%;
            height: auto;
            min-height: 0;
            object-fit: contain;
            background: #061525;
        }

        .projects .project-label {
            position: relative;
            inset: auto;
            order: -1;
            flex: 0 0 auto;
            height: clamp(118px, 19vh, 178px);
            min-height: 0;
            width: 100%;
            align-items: center;
            padding: 16px clamp(22px, 8vw, 120px);
            background: #fff;
            border: 0;
            color: #111;
            z-index: 4;
        }

        .projects .project-label > div {
            min-width: 0;
        }

        .projects .project-label strong {
            color: #111;
            font-size: clamp(32px, 6vw, 76px);
            line-height: .98;
            letter-spacing: -.055em;
            overflow-wrap: anywhere;
        }

        .projects .project-label small {
            color: #555;
            font-size: clamp(11px, 1.1vw, 14px);
            margin-top: 7px;
        }

        .projects .project-label .project-chip {
            padding: 6px 9px;
            background: #0759a8;
            font-size: 11px;
            white-space: normal;
            text-align: center;
        }

        .projects .project-view {
            top: clamp(118px, 19vh, 178px);
            bottom: 0;
        }

        @media(max-width:760px) {
            .projects .project-track {
                gap: 14px;
            }

            .projects .project-card,
            .projects .project-card img {
                min-height: 0;
                height: auto;
            }

            .projects .project-card {
                height: auto;
                min-height: 0;
                min-width: 0;
            }

            .projects .project-label {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                align-items: start;
                gap: 8px;
                height: auto;
                min-height: 0;
                padding: 16px clamp(16px, 5vw, 24px);
            }

            .projects .project-label > div {
                width: 100%;
            }

            .projects .project-label strong {
                font-size: clamp(30px, 8vw, 46px);
                line-height: 1;
            }

            .projects .project-label small {
                font-size: 12px;
                line-height: 1.5;
            }

            .projects .project-label .project-chip {
                justify-self: start;
                max-width: 100%;
                font-size: 9px;
            }

            .projects .project-view {
                top: 0;
                bottom: 0;
            }
        }

        /* Base z-index for primary hero background video */
        .hero-video-primary {
            z-index: 0;
            opacity: .7;
        }

        /* Secondary ambient video blended with screen mode above primary video */
        .hero-video-secondary {
            z-index: 1;
            opacity: .45;
            mix-blend-mode: screen;
            filter: saturate(1.15) contrast(1.04);
            pointer-events: none;
        }

        /* Keep both hero video layers visible on mobile */
        @media(max-width:760px) {
            .hero-video {
                display: block;
            }
            .hero-video-primary {
                opacity: .7;
            }
            .hero-video-secondary {
                opacity: .45;
            }
            .hero-video-fallback {
                display: none;
            }
        }

        /* Isolate service photo stacking context for overlay scrim and text */
        .services .service-photo {
            isolation: isolate;
        }

        /* Full-height dark scrim over service photos so overlaid titles remain legible */
        .services .service-photo:after {
            inset: 0;
            background: linear-gradient(180deg, rgba(3, 12, 25, .08) 0%, rgba(3, 12, 25, .12) 38%, rgba(4, 16, 32, .88) 100%);
        }

        /* Position service title directly over the lower portion of its photo */
        .services .service-card h3 {
            position: absolute;
            z-index: 2;
            top: 59px;
            left: 12px;
            right: 54px;
            text-shadow: 0 2px 8px #001126;
        }

        /* Elevate service description text with subtle shadow for crisp contrast */
        .services .service-card p {
            position: relative;
            z-index: 1;
            text-shadow: 0 1px 5px #001126;
        }

        /* Adjust photo height and overlaid title coordinates on mobile service cards */
        @media(max-width:760px) {
            .services .service-photo {
                height: 98px;
            }
            .services .service-card h3 {
                top: 52px;
                left: 8px;
                right: 47px;
                font-size: 12px;
            }
        }

        /* Whole-page tablet and phone layout adjustments */
        @media(max-width:760px) {
            .container {
                width: calc(100% - 32px);
            }

            .nav {
                gap: 10px;
            }

            .brand img {
                width: clamp(110px, 38vw, 150px);
                max-height: 58px;
            }

            .nav > .inquiry-btn {
                flex: 0 0 auto;
                gap: 7px;
                padding: 9px 10px;
                font-size: 11px;
            }

            .nav > .inquiry-btn .inquiry-arrow {
                display: none;
            }

            .section-head {
                margin-bottom: 24px;
            }

            .section-kicker {
                gap: 9px;
                letter-spacing: .14em;
            }

            .section-title {
                font-size: clamp(32px, 8vw, 46px);
            }

            .section-lead {
                padding-inline: 4px;
                font-size: 14px;
                line-height: 1.65;
            }

            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .service-card,
            .testimonial-card,
            .contact-details,
            .inquiry-form {
                min-width: 0;
            }

            .about-layout,
            .contact-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .about-values,
            .form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .field.full {
                grid-column: auto;
            }

            .about-image {
                height: clamp(220px, 72vw, 320px);
            }

            .experience-badge {
                right: 0;
                max-width: calc(100% - 24px);
            }

            .testimonial-track {
                grid-auto-columns: 100%;
            }

            .testimonial-card {
                padding: clamp(18px, 5vw, 24px);
            }

            .contact-details,
            .inquiry-form {
                padding: clamp(18px, 5vw, 24px);
            }

            .contact-item,
            .contact-item > div {
                min-width: 0;
            }

            .contact-item a,
            .contact-item address {
                overflow-wrap: anywhere;
            }

            .whatsapp-cta {
                flex-wrap: wrap;
                padding-inline: 10px;
                text-align: center;
            }

            .footer-row {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .footer-note {
                line-height: 1.6;
                overflow-wrap: anywhere;
            }

            .footer-links {
                order: initial;
                gap: 12px 18px;
            }

            .floating-whatsapp {
                bottom: calc(14px + env(safe-area-inset-bottom, 0px));
            }
        }

        @media(max-width:430px) {
            .container {
                width: calc(100% - 28px);
            }

            .hero-overline {
                gap: 7px;
                font-size: 8px;
                letter-spacing: .1em;
            }

            .hero h1 {
                font-size: clamp(46px, 14.5vw, 62px);
                letter-spacing: -.08em;
            }

            .hero-copy {
                font-size: 13px;
            }

            .hero-actions .inquiry-btn {
                max-width: 100%;
            }

            .projects .project-label {
                gap: 10px;
                padding-inline: 16px;
            }

            .projects .project-label .project-chip {
                max-width: 38%;
                padding: 6px 8px;
            }

            .floating-whatsapp {
                right: 12px;
                width: 46px;
                height: 46px;
            }
        }
    </style>
</head>
<body>
    <!-- ======================================================================
         HEADER & PRIMARY NAVIGATION
         ====================================================================== -->
    <header class="site-header" id="siteHeader">
        <div class="container nav">
            <!-- Brand logo linking smoothly back to the top hero section -->
            <a class="brand" href="#home" aria-label="SATASME home"><img src="https://satasme.lk/images/white%20logo.png" alt="SATASME — Empowering Success Through Innovative Solutions"></a>
            <!-- Header inquiry shortcut button (keep inline text/SVG spacing exact for inline-flex gap) -->
            <a class="inquiry-btn" href="#contact"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-5 3v-5.5a2.5 2.5 0 0 1-1-2V6.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 7 6 4 6-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Inquiry Now<span class="inquiry-arrow"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
        </div>
    </header>

    <!-- ======================================================================
         MAIN PAGE CONTENT
         ====================================================================== -->
    <main>
        <!-- ==================================================================
             HERO SECTION (#home)
             ================================================================== -->
        <section class="hero" id="home" aria-label="SATASME company portfolio">
            <!-- Dual-layer ambient video background with static fallback layer -->
            <div class="hero-backdrop">
                <!-- Primary full-bleed background video with poster image -->
                <video class="hero-video hero-video-primary" id="heroVideo" autoplay muted loop playsinline preload="metadata">
                    <source src="{{ asset('videos/3141208-hd_1920_1080_25fps.mp4') }}" type="video/mp4">
                    <source src="https://videos.pexels.com/video-files/3141208/3141208-hd_1920_1080_25fps.mp4" type="video/mp4">
                </video>
                <!-- Secondary screen-blended local overlay video served from public/videos -->
                <video class="hero-video hero-video-secondary" autoplay muted loop playsinline preload="metadata" aria-hidden="true"><source src="{{ asset('videos/' . rawurlencode('WhatsApp Video 2026-12-09 at 3.24.11 PM.mp4')) }}" type="video/mp4"></video>
                <!-- Static background image container populated by JS for reduced-motion fallback -->
                <div class="hero-video-fallback"></div>
            </div>
            <!-- Dark gradient overlay ensuring crisp hero text contrast -->
            <div class="hero-overlay"></div>
            <!-- Subtle diagonal blue/cyan light beams -->
            <div class="hero-lines"></div>

            <!-- Hero foreground typography and call-to-action buttons -->
            <div class="container hero-content">
                <!-- Company name badge with glowing live indicator dot -->
                <div class="hero-overline"><span class="live-dot"></span>SATASME HOLDINGS (PVT) LTD</div>
                <!-- Main two-line hero headline -->
                <h1><span class="word-white">OUR</span><span class="word-blue">PORTFOLIO</span></h1>
                <!-- Hero value proposition copy -->
                <p class="hero-copy">Explore our digital creativity, innovative solutions and the projects that demonstrate how we transform ideas into impactful digital experiences.</p>
                <!-- Primary and secondary hero action buttons -->
                <div class="hero-actions">
                    <!-- Scrolls down to the portfolio showcase -->
                    <a class="inquiry-btn hero-cta" href="#projects">Explore Our Work <span class="inquiry-arrow"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <!-- Scrolls down to the contact form -->
                    <a class="inquiry-btn" href="#contact"><svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-5 3v-5.5a2.5 2.5 0 0 1-1-2V6.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 7 6 4 6-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Talk Now</a>
                </div>
            </div>

            <!-- Animated mouse scroll indicator linking to Services -->
            <a class="scroll-cue" href="#services"><span class="scroll-mouse"></span>Scroll Down</a>
        </section>

       
        <!-- ==================================================================
             PROJECTS / WEB DESIGN PORTFOLIOS SECTION (#projects)
             ================================================================== -->
        <section class="projects" id="projects">
            <div class="container">
                <!-- Section heading block animated on scroll -->
                <div class="section-head reveal">
                    <div class="section-kicker">Latest Work</div>
                    <h2 class="section-title">Web Design <span>Portfolios</span></h2>
                    <p class="section-lead">Selected previews from SATASME’s published web design portfolio.</p>
                </div>

               

                <!-- Projects stacked vertically in normal page flow -->
                <div class="project-track" id="projectTrack" aria-label="SATASME portfolio image previews">
                    {{-- Define metadata (title, short summary, industry category) keyed by image number --}}
                    @php($projectDetails = [
                        1 => ['title' => 'MHEC-J Engineering', 'description' => 'Transport and infrastructure engineering', 'category' => 'Engineering'],
                        2 => ['title' => 'OpenReact', 'description' => 'Cybersecurity, cloud and business IT solutions', 'category' => 'IT Solutions'],
                        3 => ['title' => 'SCPC Metal', 'description' => 'Metal recycling and scrap reselling', 'category' => 'Recycling'],
                        4 => ['title' => 'Harrow Breakers', 'description' => 'Scrap vehicles and used auto parts', 'category' => 'Auto Parts'],
                        5 => ['title' => 'Siyane Capital', 'description' => 'Gold loans and financial services', 'category' => 'Finance'],
                        6 => ['title' => 'Andawala Estate', 'description' => 'Ceylon cinnamon and premium spice exports', 'category' => 'Spices & Exports'],
                        7 => ['title' => 'Hants', 'description' => 'Mattresses, beds and furniture online store', 'category' => 'Furniture'],
                        9 => ['title' => 'Metroll', 'description' => 'Steel building products and architectural solutions', 'category' => 'Building Products'],
                        10 => ['title' => 'Uni Pack Enterprises', 'description' => 'Paper-based packaging and manufacturing', 'category' => 'Packaging'],
                        11 => ['title' => 'Mirage Foods', 'description' => 'Organic foods, wellness products and beverages', 'category' => 'Food & Beverage'],
                        12 => ['title' => 'Techvetra', 'description' => 'SAP Business One and enterprise IT services', 'category' => 'SAP Services'],
                        13 => ['title' => 'Fadna', 'description' => 'Tea, herbal food and wellness products', 'category' => 'Wellness'],
                        14 => ['title' => 'Welfare Benefits Board', 'description' => 'Aswesuma welfare benefits information and portal', 'category' => 'Public Services'],
                        15 => ['title' => 'FutureEd DigiLearn', 'description' => 'IELTS preparation, practice tests and e-learning', 'category' => 'Education'],
                        16 => ['title' => 'MoveXpress', 'description' => 'Moving, removals and relocation services', 'category' => 'Relocation'],
                        17 => ['title' => 'Modern Art Framing', 'description' => 'Custom framing and online art products', 'category' => 'Home & Art'],
                        18 => ['title' => "70's Eco Village", 'description' => 'Eco-villa stays and online booking', 'category' => 'Hospitality'],
                    ])

                    {{-- Match each project to its existing public preview image. --}}
                    @php($projectImages = [
                        1 => '1 (1).png',
                        2 => '1 (2).png',
                        3 => '1 (3).png',
                        4 => '1 (4).png',
                        5 => '1 (5).png',
                        6 => '1 (6).png',
                        7 => '1 (7).png',
                        9 => '1 (9).png',
                        10 => '1 (10).png',
                        11 => '1 (11).png',
                        12 => '1.png',
                        13 => '2.png',
                        14 => '3.png',
                        15 => '4f.png',
                        16 => '5f.png',
                        17 => '6.png',
                        18 => '7.png',
                    ])

                    {{-- Render all 17 available project previews (ID 08 is not present). --}}
                    @foreach ([1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18] as $project)
                        {{-- URL-encode spaces and parentheses in source filenames. --}}
                        @php($projectImage = asset('images/projects/' . rawurlencode($projectImages[$project])))
                        {{-- Render a project title panel and its preview image --}}
                        <article class="project-card">
                            <img src="{{ $projectImage }}" alt="{{ $projectDetails[$project]['title'] }} website preview" loading="lazy" decoding="async">
                            <a class="project-view" href="{{ $projectImage }}" target="_blank" rel="noopener" aria-label="Open {{ $projectDetails[$project]['title'] }} project preview"></a>
                            <div class="project-label">
                                <div>
                                    <strong>{{ $projectDetails[$project]['title'] }}</strong>
                                    <small>{{ $projectDetails[$project]['description'] }}</small>
                                </div>
                                <span class="project-chip">{{ $projectDetails[$project]['category'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Dynamic pagination dots container populated by wireCarousel() -->
                <div class="project-dots" id="projectDots" aria-label="Choose portfolio group"></div>
                <!-- Explanatory note below the portfolio carousel -->
                <p class="projects-foot">Project previews link to their published portfolio images; project names and client destinations are not listed on the source site.</p>
            </div>
        </section>

        
        <!-- ==================================================================
             TESTIMONIALS SECTION
             ================================================================== -->
        <section class="testimonials section">
            <div class="container">
                <!-- Testimonials section heading -->
                <div class="section-head reveal">
                    <div class="section-kicker">Testimonials</div>
                    <h2 class="section-title">What Our Clients <span>Say</span></h2>
                    <p class="section-lead">Feedback published by SATASME’s clients.</p>
                </div>

                <!-- Carousel navigation controls for testimonials -->
                <div class="project-controls">
                    <button class="circle-control" id="testimonialPrev" aria-label="Previous testimonial"><svg viewBox="0 0 24 24" fill="none"><path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    <button class="circle-control" id="testimonialNext" aria-label="Next testimonial"><svg viewBox="0 0 24 24" fill="none"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                </div>

                <!-- Horizontal testimonial card track -->
                <div class="testimonial-track" id="testimonialTrack">
                    <!-- Testimonial 1: SCPC Metal -->
                    <article class="testimonial-card">
                        <div class="quote-mark">“</div>
                        <p>SCPC Metal praised SATASME’s professional, responsive team and a user-friendly website delivered through a collaborative process.</p>
                        <div class="client">
                            <span class="client-avatar">SC</span>
                            <div><strong>SCPC Metal (Pvt) Limited</strong><small>CEO</small></div>
                        </div>
                    </article>

                    <!-- Testimonial 2: Altra Paper Converters -->
                    <article class="testimonial-card">
                        <div class="quote-mark">“</div>
                        <p>Altra Paper Converters highlighted the team’s customer care, strong communication and attentive service.</p>
                        <div class="client">
                            <span class="client-avatar">AP</span>
                            <div><strong>Altra Paper Converters (Pvt) Limited</strong><small>Mr. Nuwan Amarasinghe · Manager, Operations</small></div>
                        </div>
                    </article>

                    <!-- Testimonial 3: Redbean Technologies -->
                    <article class="testimonial-card">
                        <div class="quote-mark">“</div>
                        <p>Redbean Technologies valued the professional website design and continues to work with SATASME on digital marketing.</p>
                        <div class="client">
                            <span class="client-avatar">RT</span>
                            <div><strong>Redbean Technologies (Pvt) Limited</strong><small>CEO</small></div>
                        </div>
                    </article>
                </div>

                <!-- Dynamic pagination dots populated by wireCarousel() -->
                <div class="testimonial-dots" id="testimonialDots" aria-label="Choose testimonial"></div>
            </div>
        </section>

        <!-- ==================================================================
             CONTACT US & INQUIRY FORM SECTION (#contact)
             ================================================================== -->
        <section class="contact section" id="contact">
            <div class="container">
                <!-- Contact section header -->
                <div class="contact-head reveal">
                    <div class="section-kicker">Let’s Talk</div>
                    <h2 class="section-title">Start a <span>Conversation</span></h2>
                    <p class="section-lead">Tell us what you’re looking for. Reach the SATASME team by phone, email or WhatsApp.</p>
                </div>

                <!-- Two-column contact info sidebar + interactive inquiry form -->
                <div class="contact-grid">
                    <!-- Left column: direct company contact details & WhatsApp CTA -->
                    <aside class="contact-details reveal">
                        <h3>Contact SATASME</h3>
                        <p>SATASME Holdings (Pvt) Ltd<br>No 44/B, Highlevel Road, Kaluaggala, Hanwella, Sri Lanka.</p>

                        <!-- Phone contact channel -->
                        <div class="contact-item">
                            <span class="contact-item-icon"><svg viewBox="0 0 24 24" fill="none"><path d="M7 3h3l2 5-2.3 1.6a15 15 0 0 0 4.7 4.7L16 12l5 2v3c0 2-2 4-4 4C9.3 20.5 3.5 14.7 3 7c0-2 2-4 4-4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                            <div><small>Phone</small><a href="tel:+94705858000">+94 70 58 58 000</a></div>
                        </div>

                        <!-- Email contact channel -->
                        <div class="contact-item">
                            <span class="contact-item-icon"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                            <div><small>Email</small><a href="mailto:satasmesrilanka@gmail.com">satasmesrilanka@gmail.com</a></div>
                        </div>

                        <!-- WhatsApp contact channel -->
                        <div class="contact-item">
                            <span class="contact-item-icon"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.11 0C5.56 0 .23 5.33.23 11.88c0 2.09.55 4.15 1.59 5.95L.13 24l6.32-1.66a11.86 11.86 0 0 0 5.66 1.44h.01c6.55 0 11.88-5.33 11.88-11.89 0-3.18-1.24-6.16-3.48-8.41ZM12.11 21.76h-.01c-1.77 0-3.5-.48-5.01-1.37l-.36-.21-3.75.98 1-3.65-.24-.37a9.87 9.87 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.89-9.9 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.88-9.89 9.88Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg></span>
                            <div><small>WhatsApp</small><a href="https://wa.me/94705858000" target="_blank" rel="noopener">+94 70 58 58 000</a></div>
                        </div>

                        <!-- Dynamic WhatsApp inquiry link updated live from form inputs via JS -->
                        <a class="whatsapp-cta" id="whatsappInquiry" href="https://wa.me/94705858000" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.11 0C5.56 0 .23 5.33.23 11.88c0 2.09.55 4.15 1.59 5.95L.13 24l6.32-1.66a11.86 11.86 0 0 0 5.66 1.44h.01c6.55 0 11.88-5.33 11.88-11.89 0-3.18-1.24-6.16-3.48-8.41ZM12.11 21.76h-.01c-1.77 0-3.5-.48-5.01-1.37l-.36-.21-3.75.98 1-3.65-.24-.37a9.87 9.87 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.89-9.9 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.88-9.89 9.88Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>Send an Inquiry on WhatsApp</a>
                    </aside>

                    <!-- Right column: inquiry form wired to Laravel EmailJS config and mailto fallback -->
                    <form class="inquiry-form reveal" id="inquiryForm" data-service-id="{{ config('services.emailjs.service_id') }}" data-template-id="{{ config('services.emailjs.template_id') }}" data-public-key="{{ config('services.emailjs.public_key') }}" novalidate>
                        <h3>Send an Inquiry</h3>
                        <p>Share a few details and SATASME will be in touch.</p>

                        <!-- Form field layout grid -->
                        <div class="form-grid">
                            <!-- Full name (required) -->
                            <div class="field"><label for="fullName">Full Name *</label><input id="fullName" name="full_name" autocomplete="name" required maxlength="100" placeholder="Your name"></div>
                            <!-- Contact phone number (required) -->
                            <div class="field"><label for="contactNumber">Contact Number *</label><input id="contactNumber" name="contact_number" type="tel" autocomplete="tel" required maxlength="24" placeholder="+94 70 58 58 000"></div>
                            <!-- Optional WhatsApp number -->
                            <div class="field full"><label for="whatsappNumber">WhatsApp Number</label><input id="whatsappNumber" name="whatsapp_number" type="tel" maxlength="24" placeholder="If different from your contact number"></div>
                            <!-- Inquiry message body (required) -->
                            <div class="field full"><label for="inquiryMessage">Message *</label><textarea id="inquiryMessage" name="message" required maxlength="3000" placeholder="How can we help?"></textarea></div>
                        </div>

                        <!-- Form submit button (keep inner SVG/text spacing exact) -->
                        <div class="form-actions">
                            <button class="inquiry-btn form-submit" type="submit"><svg viewBox="0 0 24 24" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-5 3v-5.5a2.5 2.5 0 0 1-1-2V6.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 7 6 4 6-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Send Inquiry</button>
                        </div>

                        <!-- Accessible live region for validation errors and submission status -->
                        <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- ======================================================================
         SITE FOOTER & FLOATING WHATSAPP SHORTCUT
         ====================================================================== -->
    <footer class="footer">
        <div class="container footer-row">
            <!-- Footer logo linking back to top -->
            <a href="#home" aria-label="SATASME home"><img class="footer-logo" src="https://satasme.lk/images/white%20logo.png" alt="SATASME"></a>
            <!-- Dynamic copyright year injected via JavaScript -->
            <span class="footer-note">© <span id="year"></span> SATASME Holdings (Pvt) Ltd · Empowering Success Through Innovative Solutions</span>
            <!-- Quick footer anchor navigation -->
            <nav class="footer-links" aria-label="Footer navigation">
               
            </nav>
        </div>
    </footer>

    <!-- Persistent bottom-right floating WhatsApp action button -->
    <a class="floating-whatsapp" href="https://wa.me/94705858000" target="_blank" rel="noopener" aria-label="Contact SATASME on WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.11 0C5.56 0 .23 5.33.23 11.88c0 2.09.55 4.15 1.59 5.95L.13 24l6.32-1.66a11.86 11.86 0 0 0 5.66 1.44h.01c6.55 0 11.88-5.33 11.88-11.89 0-3.18-1.24-6.16-3.48-8.41ZM12.11 21.76h-.01c-1.77 0-3.5-.48-5.01-1.37l-.36-.21-3.75.98 1-3.65-.24-.37a9.87 9.87 0 0 1-1.51-5.26c0-5.46 4.44-9.9 9.89-9.9 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.88-9.89 9.88Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg></a>

    <!-- ======================================================================
         CLIENT-SIDE INTERACTIVITY & FORM HANDLING SCRIPT
         ====================================================================== -->
    <script>
        (() => {
            // ------------------------------------------------------------------
            // 1. ENVIRONMENT & CORE DOM REFERENCES
            // ------------------------------------------------------------------
            // Detect whether the user prefers reduced motion in OS/browser settings
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            // Fixed header element toggled on scroll
            const header = document.getElementById('siteHeader');

            // ------------------------------------------------------------------
            // 2. STICKY HEADER STYLE & HERO VIDEO PARALLAX ON SCROLL
            // ------------------------------------------------------------------
            const setHeader = () => {
                // Add solid scrolled styling once page scrolls past 35px
                header.classList.toggle('scrolled', window.scrollY > 35);
                // Apply subtle vertical parallax to hero videos on desktop when motion is allowed
                if (!reduceMotion && window.innerWidth > 760) {
                    document.querySelectorAll('.hero-video').forEach(video => video.style.transform = `scale(1.04) translate3d(0,${Math.min(window.scrollY * .08, 60)}px,0)`);
                }
            };
            // Attach passive scroll listener and sync initial state on page load
            window.addEventListener('scroll', setHeader, { passive: true });
            setHeader();

            // ------------------------------------------------------------------
            // 2. SCROLL REVEAL ANIMATION OBSERVER
            // ------------------------------------------------------------------
            // Reveal elements with .reveal once at least 12% enters the viewport, then unobserve
            const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            }), { threshold: .12 });
            // Attach observer to every .reveal element
            document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

            // ------------------------------------------------------------------
            // 3. HERO VIDEO FALLBACK & REDUCED-MOTION PAUSE
            // ------------------------------------------------------------------
            // Reference primary hero video element
            const heroVideo = document.getElementById('heroVideo');
            // Reference fallback backdrop layer and assign static Unsplash poster image
            const heroFallback = document.querySelector('.hero-video-fallback');
            heroFallback.style.backgroundImage = 'url("https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80")';
            // Keep the hero background video playing even when reduced motion is preferred.

            // ------------------------------------------------------------------
            // 4. Project navigation and testimonial carousel controller
            // ------------------------------------------------------------------
            function wireCarousel(trackId, prevId, nextId, dotsId) {
                // Locate the scrollable carousel track; exit early if missing
                const track = document.getElementById(trackId);
                if (!track) return;

                // Snapshot child card elements and pagination dot container
                const cards = [...track.children];
                const dotsHost = document.getElementById(dotsId);
                const vertical = trackId === 'projectTrack';
                // Determine visible cards per page based on current responsive breakpoint
                const perPage = () => vertical ? 1 : window.matchMedia('(max-width:760px)').matches ? 1 : window.matchMedia('(max-width:1100px)').matches ? 2 : 3;
                // Track the leading visible card index
                let active = 0;
                // Compute maximum scrollable starting card index
                const maxIndex = () => Math.max(0, cards.length - perPage());

                // Rebuild pagination dots and mark the currently active group dot
                const update = () => {
                    active = Math.min(active, maxIndex());
                    if (dotsHost) {
                        dotsHost.innerHTML = '';
                        const pages = Math.max(1, Math.ceil(cards.length / perPage()));
                        for (let i = 0; i < pages; i++) {
                            const dot = document.createElement('button');
                            dot.className = (trackId === 'projectTrack' ? 'project-dot' : 'testimonial-dot') + (i === Math.floor(active / perPage()) ? ' active' : '');
                            dot.type = 'button';
                            dot.setAttribute('aria-label', `Go to ${trackId === 'projectTrack' ? 'portfolio' : 'testimonial'} group ${i + 1}`);
                            dot.addEventListener('click', () => {
                                active = i * perPage();
                                scrollToActive();
                            });
                            dotsHost.append(dot);
                        }
                    }
                };

                // Scroll track horizontally to align the active card at the start edge
                const scrollToActive = () => {
                    const card = cards[active];
                    if (card) {
                        if (vertical) {
                            card.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
                        } else {
                            track.scrollTo({ left: card.offsetLeft - track.offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
                        }
                    }
                    update();
                };

                // Wire Previous arrow button (wraps around to end when at index 0)
                document.getElementById(prevId)?.addEventListener('click', () => {
                    active = active <= 0 ? maxIndex() : active - 1;
                    scrollToActive();
                });

                // Wire Next arrow button (wraps around to start when at the end)
                document.getElementById(nextId)?.addEventListener('click', () => {
                    active = active >= maxIndex() ? 0 : active + 1;
                    scrollToActive();
                });

                // Sync active index and pagination dots when user drags/swipes the track manually
                const syncActive = () => {
                    const first = cards[0];
                    if (!first) return;
                    if (vertical) {
                        const viewportMidpoint = window.innerHeight / 2;
                        active = cards.reduce((closestIndex, card, index) =>
                            Math.abs(card.getBoundingClientRect().top + card.getBoundingClientRect().height / 2 - viewportMidpoint) <
                            Math.abs(cards[closestIndex].getBoundingClientRect().top + cards[closestIndex].getBoundingClientRect().height / 2 - viewportMidpoint)
                                ? index : closestIndex, 0);
                        update();
                        return;
                    }
                    const style = getComputedStyle(track);
                    const size = first.getBoundingClientRect().width + parseFloat(style.columnGap || 0);
                    active = Math.max(0, Math.min(maxIndex(), Math.round(track.scrollLeft / size)));
                    update();
                };

                (vertical ? window : track).addEventListener('scroll', syncActive, { passive: true });

                // Recalculate page dots when viewport resizes across breakpoints
                window.addEventListener('resize', update, { passive: true });
                // Render initial dot state
                update();
            }

            // Initialize both the Projects carousel and the Testimonials carousel
            wireCarousel('projectTrack', 'projectPrev', 'projectNext', 'projectDots');
            wireCarousel('testimonialTrack', 'testimonialPrev', 'testimonialNext', 'testimonialDots');

            // ------------------------------------------------------------------
            // 7. FOOTER COPYRIGHT YEAR
            // ------------------------------------------------------------------
            // Populate footer copyright year dynamically with current year
            document.getElementById('year').textContent = new Date().getFullYear();

            // ------------------------------------------------------------------
            // 8. INQUIRY FORM VALIDATION, WHATSAPP BUILDER & EMAILJS SUBMISSION
            // ------------------------------------------------------------------
            // Reference form, status message container, and live WhatsApp inquiry button
            const form = document.getElementById('inquiryForm');
            const status = document.getElementById('formStatus');
            const whatsapp = document.getElementById('whatsappInquiry');

            // Helper to read and trim all current form field values
            const getValues = () => ({
                name: document.getElementById('fullName').value.trim(),
                contact: document.getElementById('contactNumber').value.trim(),
                wa: document.getElementById('whatsappNumber').value.trim(),
                message: document.getElementById('inquiryMessage').value.trim()
            });

            // Validate phone numbers: allow common formatting characters and 7-15 digits
            const validPhone = value => {
                const digits = value.replace(/\D/g, '');
                return digits.length >= 7 && digits.length <= 15 && /^[+\d\s().-]+$/.test(value);
            };

            // Rebuild the WhatsApp pre-filled message URL as the user types in the form
            function updateWhatsApp() {
                const v = getValues();
                const body = `Hello SATASME, I would like to make an inquiry.\n\nName: ${v.name || '[Your name]'}\nContact number: ${v.contact || '[Your contact number]'}\nWhatsApp number: ${v.wa || v.contact || '[Your WhatsApp number]'}\n\nMessage:\n${v.message || '[Your inquiry]'}`;
                whatsapp.href = `https://wa.me/94705858000?text=${encodeURIComponent(body)}`;
            }

            // Listen for input events on all form fields to keep WhatsApp link updated
            ['fullName', 'contactNumber', 'whatsappNumber', 'inquiryMessage'].forEach(id => document.getElementById(id).addEventListener('input', updateWhatsApp));
            updateWhatsApp();

            // Timer reference to auto-dismiss success alerts after 3 seconds
            let statusTimer;

            // Display a styled status banner under the form
            function showStatus(message, type) {
                window.clearTimeout(statusTimer);
                status.textContent = message;
                status.className = `form-status show ${type}`;
                if (type === 'success') {
                    statusTimer = window.setTimeout(() => {
                        status.classList.remove('show');
                        status.textContent = '';
                    }, 3000);
                }
            }

            // Fallback helper opening the user's default mail client if EmailJS keys are absent
            function openMailto(v) {
                const body = `Full Name: ${v.name}\nContact Number: ${v.contact}\nWhatsApp Number: ${v.wa || 'Not provided'}\n\nMessage:\n${v.message}`;
                window.location.href = `mailto:satasmesrilanka@gmail.com?subject=${encodeURIComponent('Website inquiry from ' + v.name)}&body=${encodeURIComponent(body)}`;
            }

            // Handle inquiry form submission with validation, EmailJS lazy-loading, and fallback
            form.addEventListener('submit', async event => {
                // Prevent full-page browser form submission reload
                event.preventDefault();
                // Extract trimmed input values
                const v = getValues();

                // Validate required fields
                if (!v.name || !v.contact || !v.message) {
                    showStatus('Please complete your name, contact number and message.', 'error');
                    return;
                }

                // Validate primary contact number and optional WhatsApp number
                if (!validPhone(v.contact) || (v.wa && !validPhone(v.wa))) {
                    showStatus('Please enter a valid phone number using 7 to 15 digits.', 'error');
                    return;
                }

                // Read EmailJS credentials injected from Laravel config via data attributes
                const serviceId = form.dataset.serviceId;
                const templateId = form.dataset.templateId;
                const publicKey = form.dataset.publicKey;

                // Fall back to mailto: if EmailJS credentials are not configured in .env
                if (!serviceId || !templateId || !publicKey) {
                    showStatus('Email delivery is not configured yet. Your email application will open with this inquiry ready to send.', 'info');
                    openMailto(v);
                    return;
                }

                // Disable submit button while sending request
                const submit = form.querySelector('[type=submit]');
                submit.disabled = true;
                submit.style.opacity = '.7';

                try {
                    // Lazy-load the EmailJS browser SDK on first submission if not already loaded
                    if (!window.emailjs) {
                        await new Promise((resolve, reject) => {
                            const script = document.createElement('script');
                            script.src = 'https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js';
                            script.onload = resolve;
                            script.onerror = () => reject(new Error('Email service could not load.'));
                            document.head.append(script);
                        });
                    }

                    // Initialize EmailJS with the configured public key and send the inquiry payload
                    window.emailjs.init({ publicKey });
                    await window.emailjs.send(serviceId, templateId, {
                        to_email: 'satasmesrilanka@gmail.com',
                        from_name: v.name,
                        contact_number: v.contact,
                        whatsapp_number: v.wa || 'Not provided',
                        message: v.message,
                        reply_to: 'satasmesrilanka@gmail.com'
                    });

                    // Notify user, clear form fields, and reset live WhatsApp message template
                    showStatus('Your inquiry was sent successfully. Thank you for contacting SATASME.', 'success');
                    form.reset();
                    updateWhatsApp();
                } catch (error) {
                    // Display user-friendly error message if SDK loading or API delivery fails
                    showStatus('We could not send your inquiry. Please try again or email satasmesrilanka@gmail.com directly.', 'error');
                } finally {
                    // Restore submit button interactivity regardless of outcome
                    submit.disabled = false;
                    submit.style.opacity = '1';
                }
            });
        })();
    </script>
</body>
</html>
