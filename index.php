<?php include 'header.php'; ?>
<!-- PRELOADER -->
<!-- <div class="sr-page-loader">
    <img src="https://i.gifer.com/ZZ5H.gif" width="70">
</div> -->

<input type="checkbox" id="sr-close-toggle">

<!-- POPUP -->
<div class="sr-popup">

    <div class="sr-form">

        <label for="sr-close-toggle" class="sr-close">✕</label>

        <h2 style="color: #101480;font-size: 26px;font-weight: 600;">Register to Visit</h2>
        <div class="sr-grid">
            <div class="sr-field">
                <label class="sr-label">Title</label>
                <select>
                    <option>Mr.</option>
                    <option>Ms.</option>
                </select>
            </div>

            <div class="sr-field">
                <label class="sr-label">Name *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Designation *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Company Name *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Email *</label>
                <input type="email">
            </div>

            <div class="sr-field sr-full">
                <label class="sr-label">Full Address</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">City *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Pincode *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">State *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Country *</label>
                <input type="text">
            </div>

            <div class="sr-field">
                <label class="sr-label">Mobile *</label>
                <input type="text">
            </div>

            <div class="sr-check">
                <p style="color: #101480;font-size: 16px;font-weight: 600;">Expected to visit</p>
                <label><input type="checkbox"> September 10</label>
                <label><input type="checkbox"> September 11</label>
                <label><input type="checkbox"> September 12</label>
            </div>

            <div class="sr-submit">
                <button>Submit</button>
            </div>
        </div>
    </div>
</div>




<!--Header New Start-->
<header class="sr-header">
    <div class="sr-container">

        <!-- LEFT -->
        <div class="sr-header-left">
            <h1 class="sr-logo">PDAS <span>2026</span></h1>
            <p class="sr-subtitle">PENINSULA DEFENCE & AEROSPACE SUMMIT</p>

            <a href="#" class="sr-btn">EXHIBITOR CONTRACT (INR)</a>
        </div>

        <!-- RIGHT -->
        <div class="sr-header-right">
            <p class="sr-venue"><span>VENUE:</span> Chennai Trade Centre</p>
            <p class="sr-location">Chennai, Tamil Nadu, India</p>

            <p class="sr-dates"><span>DATES:</span> 20 – 22 November 2026</p>
        </div>
    </div>
    <div class="sr-wrapper" style="display:flex;flex-wrap:wrap;gap:15px;justify-content: center;padding-top: 20px;">
        <div class="sr-gradient">
            <div class="sr-date" id="srDate">
                22/11/2026
            </div>
        </div>
        <div class="sr-gradient">
            <div class="sr-box">
                <span class="sr-number" id="srDays">00</span>
                <p style="color:white" class="sr-label">Days</p>
            </div>
        </div>
        <div class="sr-gradient">
            <div class="sr-box">
                <span class="sr-number" id="srHours">00</span>
                <p style="color:white" class="sr-label">Hours</p>
            </div>
        </div>
        <div class="sr-gradient">
            <div class="sr-box">
                <span class="sr-number" id="srMinutes">00</span>
                <p style="color:white" class="sr-label">Minutes</p>
            </div>
        </div>
    </div>
</header>
<!--Header New End-->

<!-- main body start -->
<main>

    <!--Start About us-->
    <!-- about section -->
    <section>
        <div class="container pt-20 pb-20px">
            <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-30px">
                <!-- about left -->
                <div class="lg:mr-30px relative mb-10 lg:mb-0">
                    <img src="assets/images/home/pdas-aerospace.png" alt="" class="max-w-full">
                </div>
                <!-- about right -->
                <div>
                    <div class="mb-5">
                        <p
                            class="text-sm md:text-15px lg:text-base text-secondary-color bg-secondary-color bg-opacity-10 capitalize mb-15px py-1px px-5 rounded-full inline-block font-semibold">
                            <span class="leading-1.3">about us</span>
                        </p>
                        <h2
                            class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold mb-15px">
                            <span class="leading-1.3" style="color: #101480;font-size: 23px;font-weight: 600;">
                                The PDAS Master Narrative <br>
                                Chennai, Tamil Nadu and the Peninsula as the Next Engine of India’s Defence Industrial
                                Growth
                            </span>
                        </h2>
                        <p class="text-sm lg:text-base max-w-500px">
                            <span class="leading-1.8 lg:leading-1.8">In the evolving geopolitical landscape of the
                                twenty-first
                                century, technological capability and industrial strength have become central pillars of
                                national
                                power. Nations that control advanced technologies, manufacturing ecosystems, and secure
                                supply chains
                                possess a decisive strategic advantage.</span>
                        </p>
                    </div>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-4 pt-4">
                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="flaticon-home-2 text-xl text-secondary-color bg-color-6 w-45px h-45px flex items-center justify-center mr-25px rounded-100%"></i>
                            <span class="leading-1.8">Precision Engineering</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="flaticon-mountain text-xl text-secondary-color bg-color-6 w-45px h-45px flex items-center justify-center mr-25px rounded-100%"></i>
                            <span class="leading-1.8">Automotive Manufacturing</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="flaticon-heart text-xl text-secondary-color bg-color-6 w-45px h-45px flex items-center justify-center mr-25px rounded-100%"></i>
                            <span class="leading-1.8">Aerospace Components</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="flaticon-secure text-xl text-secondary-color bg-color-6 w-45px h-45px flex items-center justify-center mr-25px rounded-100%"></i>
                            <span class="leading-1.8">Electronics and Avionics</span>
                        </li>
                    </ul>

                    <div class="bg-secondary-color bg-opacity-5 mt-30px mb-10">
                        <p class="text-sm lg:text-base p-5 border-l-4 border-secondary-color">
                            <span class="leading-1.8">
                                These capabilities provide the foundation for a strong defence manufacturing base.
                            </span>
                        </p>
                    </div>
                    <div>
                        <h5
                            class="uppercase text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block">
                            <span
                                class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black hover:bg-primary-cogroup-lor z-1 group-hover:w-0 transition-all duration-300"></span>
                            <a href="about.php"
                                class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px"
                                style="background-color: #101480;color: white;border: none;padding: 12px 26px;">Read
                                More</a>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End About us-->

    <!--Start Last-->
    <section style="margin-top: 15px;">
        <div class="bg-[url('assets/images/pdas-footer-bg.png')] bg-top bg-no-repeat"
            style="background-image: url('assets/images/pdas-footer-bg.png');background-position: bottom;">
            <div class="container pt-115px pb-20px">
                <!-- section heading -->
                <div class="mb-10px">
                    <h2 class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-white font-bold">
                        <span class="leading-1.3 market-overview">Indian Market Overview
                        </span>
                    </h2>
                </div>
                <!-- upcoming project slider -->

                <div class="swiper-container upcoming-project-slider-container -mx-15px relative">
                    <div class="swiper project-slider-container static">
                        <div class="swiper-wrapper items-stretch">
                            <!-- slide  1 -->
                            <div class="swiper-slide mb-65px lg:mb-50px px-15px">
                                <div
                                    class="grid grid-cols-1 lg:grid-cols-12 gap-y-30px py-30px px-15px lg:pr-30px mt-10px shadow-box-shadow-4 bg-white">
                                    <!-- banner area -->
                                    <div class="lg:col-start-1 lg:col-span-7 px-15px">
                                        <img src="assets/images/pdas-aero.png" alt="PDAS Aerospace" class="w-full">
                                    </div>
                                    <!-- content area -->
                                    <div class="lg:col-start-8 lg:col-span-5 px-15px bg-section-bg-1">
                                        <div class="md:px-5 py-50px">
                                            <h2
                                                class="text-2xl md:text-26px lg:text-3xl xl:text-4xl text-heading-color font-bold mb-30px">
                                                <span class="leading-1.3 md:leading-1.3 lg:leading-1.3 xl:leading-1.3"
                                                    style="color: #101480;font-size: 20px;font-weight: 600;">Indian
                                                    Aerospace & Defence
                                                </span>
                                                <p style="padding-top: 10px;font-weight: 500;font-size: 16px;">
                                                    India’s aerospace and defence sector is experiencing rapid growth
                                                    driven by modernisation of
                                                    the armed forces, strong government support, and increasing private
                                                    sector participation.
                                                    The industry is emerging as one of the fastest-growing defence
                                                    ecosystems in the world.
                                                </p>
                                            </h2>

                                            <div class="mt-30px">
                                                <h5
                                                    class="capitalize text-sm md:text-base text-white relative group whitespace-nowrap font-normal transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block mr-15px mb-0">
                                                    <span
                                                        class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-primary-color z-1 group-hover:w-0 transition-all duration-300"></span>
                                                    <a href="#"
                                                        class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px"
                                                        style="background-color: #101480;color: white;border: none;padding: 12px 26px;">View
                                                        More</a>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- slide  2 -->
                            <div class="swiper-slide mb-65px lg:mb-50px px-15px">
                                <div
                                    class="grid grid-cols-1 lg:grid-cols-12 gap-y-30px py-30px px-15px lg:pr-30px mt-10px shadow-box-shadow-4 bg-white">
                                    <!-- banner area -->
                                    <div class="lg:col-start-1 lg:col-span-7 px-15px">
                                        <img src="assets/images/pdas-defence.png" alt="" class="w-full">
                                    </div>
                                    <!-- content area -->
                                    <div class="lg:col-start-8 lg:col-span-5 px-15px bg-section-bg-1">
                                        <div class="md:px-5 py-50px">
                                            <h2
                                                class="text-2xl md:text-26px lg:text-3xl xl:text-4xl text-heading-color font-bold mb-10px">
                                                <span class="leading-1.3 md:leading-1.3 lg:leading-1.3 xl:leading-1.3"
                                                    style="color: #101480;font-size: 20px;font-weight: 600;">Government
                                                    Support & Industry
                                                    Growth
                                                </span>
                                            </h2>
                                            <p style="padding-top: 10px;font-weight: 500;font-size: 16px;">
                                                India’s aerospace and defence sector is experiencing rapid growth driven
                                                by modernisation of
                                                the armed forces, strong government support, and increasing private
                                                sector participation. The
                                                industry is emerging as one of the fastest-growing defence ecosystems in
                                                the world.
                                            </p>

                                            <div class="mt-30px">
                                                <h5
                                                    class="capitalize text-sm md:text-base text-white relative group whitespace-nowrap font-normal transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block mr-15px mb-0">
                                                    <span
                                                        class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-primary-color z-1 group-hover:w-0 transition-all duration-300"></span>
                                                    <a href="#"
                                                        class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px"
                                                        style="background-color: #101480;color: white;border: none;padding: 12px 26px;">View
                                                        More</a>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- pagination -->
                        <div
                            class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal !-bottom-[6px] block lg:hidden">
                            <span class="swiper-pagination-bullet" tabindex="0" role="button"
                                aria-label="Go to slide 1"></span><span
                                class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0"
                                role="button" aria-label="Go to slide 2" aria-current="true"></span><span
                                class="swiper-pagination-bullet" tabindex="0" role="button"
                                aria-label="Go to slide 3"></span>
                        </div>
                        <!--  navigation -->
                        <div class="hidden lg:block">
                            <div class="swiper-button-next bg-white z-1">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <div class="swiper-button-prev bg-white z-1">
                                <i class="fas fa-arrow-left"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner section -->

    <!-- Facilities section -->
    <section class="bg-section-bg-1 relative" style="margin-top: 40px;">
        <div class="container pt-20 pb-50px">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-30px">
                <!-- Building Facilities left -->
                <div>
                    <div class="mb-5">
                        <p
                            class="text-sm md:text-15px lg:text-base text-secondary-color bg-secondary-color bg-opacity-10 capitalize mb-15px py-1px px-5 rounded-full inline-block font-semibold">
                            <span class="leading-1.3">Exhibitor Profile</span>
                        </p>
                        <h2
                            class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold mb-15px">
                            <span class="leading-1.3" style="color: #101480;font-size: 26px;font-weight: 600;">
                                Key Exhibitor Categories
                            </span>
                        </h2>
                        <p class="text-sm lg:text-base max-w-500px">
                            <span class="leading-1.8 lg:leading-1.8">PDAS 2026 will host a diverse range of exhibitors
                                representing
                                the full spectrum of the aerospace, defence, and advanced technology ecosystem.</span>
                        </p>
                    </div>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-30px pt-4">
                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Defence Public Sector Undertakings (DPSUs)</span>
                        </li>

                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Maintenance, repair, overhaul (MRO) and logistics service
                                providers</span>
                        </li>

                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Academic institutions and research organisations</span>
                        </li>

                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Private defence manufacturers and system integrators</span>
                        </li>

                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Global aerospace companies and technology providers</span>
                        </li>

                        <li class="text-sm lg:text-base flex items-center">
                            <i
                                class="icon-done text-sm text-secondary-color bg-color-6 w-8 h-8 flex items-center justify-center mr-15px rounded-100% flex-shrink-0"></i>
                            <span class="leading-1.8">Electronics and avionics companies</span>
                        </li>
                    </ul>
                    <div style="padding-top: 25px;">
                        <h5
                            class="uppercase text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block">
                            <span
                                class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black hover:bg-primary-cogroup-lor z-1 group-hover:w-0 transition-all duration-300"></span>
                            <a href="#"
                                class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px"
                                style="background-color: #101480;color: white;border: none;padding: 12px 26px;">Read
                                More</a>
                        </h5>
                    </div>
                </div>

                <!-- Building Facilities right -->
                <div class="h-full">
                    <div class="absolute right-0 top-0 w-[48%] h-full">
                        <img src="assets/images/home/pdas-exhibitor.png" alt="" class="w-full h-full hidden lg:block">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--Start Visitor Profile-->
    <section>
        <div class="container pt-20 pb-20px">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-y-5 lg:gap-30px items-center">
                <!-- about 2 right -->
                <div class="lg:ml-30px relative mb-10 lg:mb-0">
                    <img src="assets/images/home/pdas-visitor.png" alt="" class="max-w-full">
                </div>

                <div class="mb-5">
                    <div class="mb-30px">
                        <p
                            class="text-sm md:text-15px lg:text-base text-secondary-color bg-secondary-color bg-opacity-10 capitalize mb-15px py-1px px-5 rounded-full inline-block font-semibold">
                            <span class="leading-1.3">Visitor Profile</span>
                        </p>
                        <p class="text-sm lg:text-base max-w-500px">
                            PDAS 2026 will attract a wide range of high-level visitors and decision-makers from
                            government,
                            industry, and the global defence ecosystem.
                        </p>
                        <h2
                            class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold mb-15px">
                            <span class="leading-1.3" style="color: #101480;font-size: 26px;font-weight: 600;">Key
                                Visitor
                                Categories</span>
                        </h2>
                    </div>
                    <ul class="space-y-4 pb-4">
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Representatives from national defence ministries and armed
                                forces</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Officials from related state and central government
                                authorities</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">International and national Original Equipment Manufacturers
                                (OEMs)</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Official country delegations and diplomatic representatives</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Leaders from the space and geospatial industries</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Maritime and shipbuilding industry leaders</span>
                        </li>
                        <li class="text-sm lg:text-base flex items-center">
                            <span class="w-15px h-0.5 bg-secondary-color opacity-50 inline-block mr-15px"
                                style="background-color: #101480;"></span>
                            <span class="leading-1.8">Research and development professionals</span>
                        </li>
                    </ul>
                    <div style="padding-top: 25px;">
                        <h5
                            class="uppercase text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block">
                            <span
                                class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black hover:bg-primary-cogroup-lor z-1 group-hover:w-0 transition-all duration-300"></span>
                            <a href="#"
                                class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px"
                                style="background-color: #101480;color: white;border: none;padding: 12px 26px;">Read
                                More</a>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Visitor Profile-->
    <br>
    <!--Start Highlights-->
    <section>
        <div
            class="relative z-0 before:w-full before:h-[72%] before:bg-section-bg-1 before:absolute before:left-0 before:top-0 before:-z-1">
            <div>
                <div class="container pt-30px pb-20px">
                    <!-- section heading -->
                    <div class="mb-20px">
                        <!-- <p
                class="text-sm md:text-15px lg:text-base text-secondary-color capitalize inline-block font-semibold mb-1.5">
                <span class="leading-1.3"></span>
              </p> -->
                        <h2
                            class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold">
                            <span class="leading-1.3"
                                style="color: #101480;font-size: 26px;font-weight: 600;">Highlights of PDAS
                                2026
                            </span>
                        </h2>
                    </div>

                    <div class="properties-slider-container swiper-container relative -mx-15px">
                        <!-- apartment cards  -->
                        <div class="swiper properties-slider static">
                            <div class="swiper-wrapper">
                                <!-- card 1 -->
                                <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                                        <!-- card thumbs -->
                                        <div class="relative leading-1">
                                            <a href="#" class="overflow-hidden">
                                                <img src="assets/images/highlights/high1.png"
                                                    class="w-full group-hover:scale-110 transition-all duration-700"
                                                    alt="">
                                            </a>
                                        </div>
                                        <!-- card body -->
                                        <div class="pt-25px px-5px pb-10px">
                                            <h4
                                                class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                                                <a href="#" class="hover:text-secondary-color leading-1.3"
                                                    style="color:rgb(16 20 128);font-weight: 600;">Showcase of Global
                                                    Aerospace and Defence
                                                    Excellence</a>
                                            </h4>
                                            <a href="#" class="text-sm lg:text-base text-secondary-color">
                                                <span class="leading-1.8">View More <i
                                                        class="flaticon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- card 2 -->
                                <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                                        <!-- card thumbs -->
                                        <div class="relative leading-1">
                                            <a href="#" class="overflow-hidden">
                                                <img src="assets/images/highlights/high2.png"
                                                    class="w-full group-hover:scale-110 transition-all duration-700"
                                                    alt="">
                                            </a>
                                        </div>
                                        <!-- card body -->
                                        <div class="pt-25px px-5px pb-10px">
                                            <h4
                                                class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                                                <a href="#" class="hover:text-secondary-color leading-1.3"
                                                    style="color:rgb(16 20 128);font-weight: 600;">International
                                                    conferences and knowledge
                                                    sessions</a>
                                            </h4>
                                            <a href="#" class="text-sm lg:text-base text-secondary-color">
                                                <span class="leading-1.8">View More <i
                                                        class="flaticon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- card 3 -->
                                <!-- <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                      <div class="relative leading-1">
                        <a href="#" class="overflow-hidden">
                          <img src="assets/images/highlights/high3.png"
                            class="w-full group-hover:scale-110 transition-all duration-700" alt="">
                        </a>
                      </div>
                      <div class="pt-25px px-5px pb-10px">
                        <h4 class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                          <a href="#" class="hover:text-secondary-color leading-1.3"
                            style="color:rgb(16 20 128);font-weight: 600;">International country pavilions <br><br></a>
                          <br>
                        </h4>
                        <a href="#" class="text-sm lg:text-base text-secondary-color">
                          <span class="leading-1.8">View More <i class="flaticon-right-arrow"></i></span>
                        </a>
                      </div>
                    </div>
                  </div> -->

                                <!-- card 4 -->
                                <!-- <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                      <div class="relative leading-1">
                        <a href="#" class="overflow-hidden">
                          <img src="assets/images/highlights/high4.png"
                            class="w-full group-hover:scale-110 transition-all duration-700" alt="">
                        </a>
                      </div>
                      <div class="pt-25px px-5px pb-10px">
                        <h4 class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                          <a href="#" class="hover:text-secondary-color leading-1.3"
                            style="color:rgb(16 20 128);font-weight: 600;">Exclusive CEOs’ Forum with Industry
                            Leaders</a>
                        </h4>
                        <a href="#" class="text-sm lg:text-base text-secondary-color">
                          <span class="leading-1.8">View More <i class="flaticon-right-arrow"></i></span>
                        </a>
                      </div>
                    </div>
                  </div> -->

                                <!-- card 5-->
                                <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                                        <!-- card thumbs -->
                                        <div class="relative leading-1">
                                            <a href="#" class="overflow-hidden">
                                                <img src="assets/images/highlights/high5.png"
                                                    class="w-full group-hover:scale-110 transition-all duration-700"
                                                    alt="">
                                            </a>
                                        </div>
                                        <!-- card body -->
                                        <div class="pt-25px px-5px pb-10px">
                                            <h4
                                                class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                                                <a href="#" class="hover:text-secondary-color leading-1.3"
                                                    style="color:rgb(16 20 128);font-weight: 600;">Start-up and
                                                    Innovation Pavilion <br><br></a>
                                            </h4>
                                            <a href="#" class="text-sm lg:text-base text-secondary-color">
                                                <span class="leading-1.8">View More <i
                                                        class="flaticon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- card 6 -->
                                <div class="swiper-slide mb-65px xl:mb-50px px-15px cursor-default">
                                    <div class="group p-15px shadow-box-shadow-4 bg-white">
                                        <!-- card thumbs -->
                                        <div class="relative leading-1">
                                            <a href="#" class="overflow-hidden">
                                                <img src="assets/images/highlights/high6.png"
                                                    class="w-full group-hover:scale-110 transition-all duration-700"
                                                    alt="">
                                            </a>
                                        </div>
                                        <!-- card body -->
                                        <div class="pt-25px px-5px pb-10px">
                                            <h4
                                                class="text-17px md:text-lg lg:text-xl font-semibold text-heading-color mb-3">
                                                <a href="#" class="hover:text-secondary-color leading-1.3"
                                                    style="color:rgb(16 20 128);font-weight: 600;">Strategic Networking
                                                    and Business Engagement
                                                    Sessions</a>
                                            </h4>
                                            <a href="#" class="text-sm lg:text-base text-secondary-color">
                                                <span class="leading-1.8">View More <i
                                                        class="flaticon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- pagination -->
                            <div
                                class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal !-bottom-[6px] block xl:hidden">
                                <span class="swiper-pagination-bullet" tabindex="0" role="button"
                                    aria-label="Go to slide 1"></span><span
                                    class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0"
                                    role="button" aria-label="Go to slide 2" aria-current="true"></span><span
                                    class="swiper-pagination-bullet" tabindex="0" role="button"
                                    aria-label="Go to slide 3"></span>
                            </div>
                            <!--  navigation -->
                            <div class="hidden xl:block">
                                <div class="swiper-button-next bg-white z-1">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="swiper-button-prev bg-white z-1">
                                    <i class="fas fa-arrow-left"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Highlights-->

    <!--PDAS Team Members Start-->
    <section>
        <div class="container pt-10 pb-20px">
            <div class="text-center mb-10px" bis_skin_checked="1">
                <p
                    class="text-sm md:text-15px lg:text-base text-secondary-color bg-secondary-color bg-opacity-10 capitalize 1b-15px py-0.5 px-5 rounded-full inline-block font-semibold mb-5">
                    <span class="leading-1.3">Teams</span>
                </p>
                <h2 class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold">
                    <span class="leading-1.3" style="color: #101480;font-size: 26px;font-weight: 600;">Our Team
                        Members</span>
                </h2>
            </div>
            <div class="service-cards flex flex-wrap justify-center items-center text-center -mx-15px">
                <!-- card 1 -->
                <div class="service-card basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                    <div
                        class="border border-white-6 hover:shadow-box-shadow-1 bg-white relative transition-all duration-300">
                        <div class="text-center mb-5">
                            <img src="assets/images/no-image.png" alt="" class="inline-block w-full">
                        </div>
                        <div class="text-center px-15px py-25px">
                            <h6 class="text-17px md:text-lg lg:text-xl text-heading-color font-bold mb-15px">
                                <a class="hover:text-secondary-color leading-1.3 md:leading-1.3 lg:leading-1.3" href="#"
                                    style="color: #101480;
    font-size: 20px;
    font-weight: 600;">MR. MARSHALL ANTO I</a>
                            </h6>
                            <ul class="space-y-2">
                                <li>
                                    <a href="mailto:marshallanto@thepeninsula.org.in" class="leading-1.8 flex"
                                        style="    justify-content: center;">
                                        <i class="icon-mail mr-15px mt-1" style="color: #101480;font-size: 23px;"></i>
                                        <span
                                            style="color: #0c6804;text-align: center;">marshallanto@thepeninsula.org.in</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- card 1 -->
                <div class="service-card basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                    <div
                        class="border border-white-6 hover:shadow-box-shadow-1 bg-white relative transition-all duration-300">
                        <div class="text-center mb-5">
                            <img src="assets/images/no-image.png" alt="" class="inline-block w-full">
                        </div>
                        <div class="text-center px-15px py-25px">
                            <h6 class="text-17px md:text-lg lg:text-xl text-heading-color font-bold mb-15px">
                                <a class="hover:text-secondary-color leading-1.3 md:leading-1.3 lg:leading-1.3" href="#"
                                    style="    color: #101480;
    font-size: 20px;
    font-weight: 600;">MS. ANUPAMA ATHULAN</a>
                            </h6>
                            <ul class="space-y-2">
                                <li>
                                    <a href="mailto:anupama@thepeninsula.org.in" class="leading-1.8 flex"
                                        style="    justify-content: center;">
                                        <i class="icon-mail mr-15px mt-1" style="color: #101480;font-size: 23px;"></i>
                                        <span
                                            style="color: #0c6804;text-align: center;">anupama@thepeninsula.org.in</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- card 3 -->
                <div class="service-card basis-full sm:basis-1/2 lg:basis-1/3 px-15px mb-30px">
                    <div
                        class="border border-white-6 hover:shadow-box-shadow-1 bg-white relative transition-all duration-300">
                        <div class="text-center mb-5">
                            <img src="assets/images/no-image.png" alt="" class="inline-block w-full">
                        </div>
                        <div class="text-center px-15px py-25px">
                            <h6 class="text-17px md:text-lg lg:text-xl text-heading-color font-bold mb-15px">
                                <a class="hover:text-secondary-color leading-1.3 md:leading-1.3 lg:leading-1.3" href="#"
                                    style="    color: #101480;
    font-size: 20px;
    font-weight: 600;">MR. K R RAMOORTHI</a>
                            </h6>
                            <ul class="space-y-2">
                                <li>
                                    <a href="mailto:rammoorthikr@thepeninsula.org.in" class="leading-1.8 flex"
                                        style="    justify-content: center;">
                                        <i class="icon-mail mr-15px mt-1" style="color: #101480;font-size: 23px;"></i>
                                        <span
                                            style="color: #0c6804;text-align: center;">rammoorthikr@thepeninsula.org.in</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Team Members-->
</main>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>
<?php include 'bottom.php'; ?>