<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Internship Nepal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #89aff4 100%);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .stat-card {
            background: linear-gradient(145deg, #f8fafc, #e2e8f0);
        }
        .feature-icon {
            background: linear-gradient(145deg, #3e4e67, #6c7eb1);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Hero Section -->
    <section class="hero-gradient text-black py-24 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="max-w-6xl mx-auto relative z-10">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-6 tracking-tight">About Internship Nepal</h1>
                <p class="text-xl leading-relaxed max-w-4xl mx-auto opacity-95 font-light">
                    Empowering Nepal's future workforce through meaningful internship opportunities that bridge the gap between academic excellence and professional success.
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
                    <p class="text-lg text-gray-600 leading-relaxed mb-8">
                        To create a comprehensive ecosystem that connects talented students with innovative companies, fostering professional growth and contributing to Nepal's economic development through strategic internship placements.
                    </p>
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Accelerating Career Growth</span>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">Our Vision</h3>
                    <p class="text-gray-700 leading-relaxed">
                        To become Nepal's premier internship platform, recognized for excellence in connecting talent with opportunity, and for our contribution to building a skilled, competitive workforce that drives national prosperity.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-blue-100">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Our Impact</h2>
            <div class="grid md:grid-cols-4 gap-8">
                <div class="stat-card p-8 rounded-xl text-center transform hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-blue-600 mb-2">500+</div>
                    <div class="text-gray-600 font-medium">Students Placed</div>
                </div>
                <div class="stat-card p-8 rounded-xl text-center transform hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-green-600 mb-2">150+</div>
                    <div class="text-gray-600 font-medium">Partner Companies</div>
                </div>
                <div class="stat-card p-8 rounded-xl text-center transform hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-purple-600 mb-2">95%</div>
                    <div class="text-gray-600 font-medium">Success Rate</div>
                </div>
                <div class="stat-card p-8 rounded-xl text-center transform hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-orange-600 mb-2">25+</div>
                    <div class="text-gray-600 font-medium">Industry Sectors</div>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Offer -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-6xl mx-auto">
            {{-- <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">What We Offer</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Comprehensive solutions for both students seeking opportunities and companies looking for fresh talent.
                </p>
            </div> --}}
            
            <div class="grid md:grid-cols-2 gap-12">
                <!-- For Students -->
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-10 rounded-2xl card-hover transition-all duration-300">
                    <div class="feature-icon w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.205 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.795 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.795 5 16.5 5c1.705 0 3.332.477 4.5 1.253v13C19.832 18.477 18.205 18 16.5 18s-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">For Students</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        Access curated internship opportunities across diverse industries. From tech startups to established enterprises, find the perfect match for your career aspirations.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Personalized job matching
                        </li>
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Career guidance and mentorship
                        </li>
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Skill development workshops
                        </li>
                    </ul>
                </div>

                <!-- For Companies -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-10 rounded-2xl card-hover transition-all duration-300">
                    <div class="feature-icon w-16 h-16 rounded-xl flex items-center justify-center mb-6" style="background: linear-gradient(145deg, #8b5cf6, #7c3aed);">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">For Companies</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        Connect with Nepal's brightest minds. Our platform helps you find motivated interns who bring fresh perspectives and innovative ideas to your organization.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Pre-screened candidate pool
                        </li>
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Streamlined recruitment process
                        </li>
                        <li class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Ongoing support and management
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-900 text-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Why Choose Internship Nepal?</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    We're more than just a platform – we're your partners in professional growth and organizational success.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Quality Assurance</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Rigorous screening processes ensure high-quality matches between interns and employers, maximizing success for all parties.
                    </p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Fast & Efficient</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Our streamlined processes reduce time-to-hire and help students secure opportunities quickly and efficiently.
                    </p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Ongoing Support</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Continuous support throughout the internship journey, from placement to completion, ensuring positive outcomes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-blue-300 to-purple-200 text-black text-center">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold mb-6">Ready to Get Started?</h2>
            <p class="text-xl mb-10 opacity-90">
                Join thousands of students and companies who have already discovered the power of meaningful internship connections.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-white text-blue-600 font-bold py-4 px-8 rounded-full text-lg hover:bg-gray-100 transform hover:scale-105 transition-all duration-300 shadow-lg">
                    Join as Student
                </button>
                <button class="bg-transparent border-2 border-white text-white font-bold py-4 px-8 rounded-full text-lg hover:bg-white hover:text-blue-600 transform hover:scale-105 transition-all duration-300">
                    Partner with Us
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto text-center">
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-white mb-4">Internship Nepal</h3>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Bridging the gap between academic excellence and professional success through meaningful internship opportunities.
                </p>
            </div>
            <div class="border-t border-gray-700 pt-8">
                <p class="text-gray-500">
                    © 2025 Internship Nepal. All rights reserved. Empowering Nepal's future workforce.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>