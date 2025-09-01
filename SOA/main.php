<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Siksha 'O' Anusandhan University (SOA) is a NAAC A++ accredited institution offering engineering, medical, law, business, and other professional programs. Explore our schools and programs.">
    <title>Siksha 'O' Anusandhan University - Leading Excellence in Higher Education</title>
    <link rel="icon" href="https://images.squarespace-cdn.com/content/v1/57713a8e2994cae381dd86fe/1510405002757-FP2W9HV8ZA0HP2IF3O6A/SOA-PNG.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php 
        // University data - ready for database integration 
        $university_data = [     
            'name' => 'Siksha \'O\' Anusandhan',     
            'established' => '1996',     
            'students' => '30000+',     
            'faculty' => '1500+',     
            'schools' => '15+',     
            'ranking' => 'Top 100',     
            'accreditation' => 'NAAC A++' 
        ];  

        $schools = [     
            [         
                'name' => 'ITER | SOA',                  
                'description' => 'Leading engineering education with cutting-edge technology, state-of-the-art laboratories, and strong industry partnerships. Our programs are designed to produce innovative engineers ready for tomorrow\'s challenges.',         
                'programs' => ['B.Tech', 'M.Tech', 'PhD', 'Integrated'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/iter'
            ],     
            [         
                'name' => 'IMS & SH',                  
                'description' => 'Comprehensive medical education with state-of-the-art hospital facilities, advanced research laboratories, and clinical training programs. Preparing the next generation of healthcare professionals with excellence and compassion.',         
                'programs' => ['MBBS', 'MD', 'MS', 'Nursing', 'Allied Health'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.ims.ac.in/'
            ],     
            [         
                'name' => 'IBCS | SOA',         
                'description' => 'Excellence in business education with global perspective, industry exposure, and innovative teaching methodologies.',         
                'programs' => ['MBA', 'PGDM', 'Executive MBA', 'PhD'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/ibcs'
            ],     
            [         
                'name' => 'SNIL | SOA',              
                'description' => 'Comprehensive legal education preparing future legal professionals and scholars with strong ethical foundation and practical skills.',         
                'programs' => ['BA LLB', 'BBA LLB', 'LLM', 'PhD'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/snil'
            ],     
            [         
                'name' => 'IAS | SOA',         
                'description' => 'Advanced agricultural research and education for sustainable farming practices and food security innovations.',         
                'programs' => ['B.Sc Agriculture', 'M.Sc', 'PhD', 'Diploma'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/ias'
            ],     
            [         
                'name' => 'SPS | SOA',         
                'description' => 'Advanced pharmaceutical education and research focusing on drug development, clinical pharmacy, and pharmaceutical sciences.',         
                'programs' => ['B.Pharma', 'M.Pharma', 'PhD'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/sps'
            ],
            [         
                'name' => 'SNC | SOA',         
                'description' => 'Comprehensive nursing education with focus on patient care, clinical skills, and healthcare leadership. Preparing compassionate nurses for modern healthcare challenges.',         
                'programs' => ['B.Sc Nursing', 'M.Sc', 'PhD'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/snc'
            ],
            [         
                'name' => 'SHM | SOA',                
                'description' => 'Excellence in hospitality education with industry exposure, practical training, and global hospitality management skills for the tourism and hotel industry.',         
                'programs' => ['BHMCT', 'BHMCT (Lateral Entry)', 'MHM', 'PhD'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/shm'
            ],
            [         
                'name' => 'IVS & AH | SOA',         
                'description' => 'Comprehensive veterinary education focusing on animal health, disease prevention, and livestock management for sustainable animal husbandry practices.',         
                'programs' => ['B.V.Sc. & A.H.'],         
                'link_text' => 'View Programs',
                'website_url' => 'https://www.soa.ac.in/ivsah'
            ] 
        ]; 
    ?> 
    <!-- Header -->
    <header class="header">
        <div class="top-bar">
            <div class="top-bar-content">
                <div class="contact-info">
                    <span>📞 +91-674-2351777</span>
                    <span>✉️ info@soa.ac.in</span>
                    <span>📍 Bhubaneswar, Odisha</span>
                </div>
                <div class="quick-links">
                    <a href="https://www.soa.ac.in/careers" target="_blank">Careers</a>
                    <a href="https://www.soa.ac.in/library" target="_blank">Library</a>
                    <a href="https://soaportals.com/StudentPortalSOA/" target="_blank">Student Portal</a>
                </div>
            </div>
        </div>
        
        <nav class="main-nav">
            <div class="nav-container">
                <div class="logo-section">
                    <div class="logo">
                        <img src="https://open.ieee.org/wp-content/uploads/Siksha-O-Anusandhan-Deemed-to-be-University.png" alt="SOA University Logo" />
                    </div>
                    <div class="logo-text">
                        <h1>Siksha 'O' Anusandhan</h1>
                        <p>Deemed to be University</p>
                    </div>
                </div>
                
                <ul class="nav-links">
                    <li>
                        <a href="#about">About ▼</a>
                        <div class="dropdown">
                            <a href="https://www.soa.ac.in/vision-and-mission" target="_blank">Vision & Mission</a>
                            <a href="https://en.wikipedia.org/wiki/Siksha_%27O%27_Anusandhan" target="_blank">History</a>
                            <a href="https://www.soa.ac.in/ranking" target="_blank">Accreditation</a>
                            <a href="https://www.soa.ac.in/governance-structure" target="_blank">Governance Structure</a>
                        </div>
                    </li>
                    <li>
                        <a href="#academics">Academics ▼</a>
                        <div class="dropdown">
                            <a href="https://www.soa.ac.in/institutes-dept" target="_blank">Schools & Departments</a>
                            <a href="https://www.admission.soa.ac.in/programmes-offered" target="_blank">Programs</a>
                            <a href="https://www.soa.ac.in/academic-curriculum" target="_blank">Curriculum</a>
                            <a href="https://www.soa.ac.in/library-resources" target="_blank">Library Resources</a>
                            <a href="https://www.soa.ac.in/btech-academic-regulation" target="_blank">Academic Regulations</a>
                        </div>
                    </li>
                    <li>
                        <a href="#admissions">Admissions ▼</a>
                        <div class="dropdown">
                            <a href="https://www.admission.soa.ac.in/admissions-procedure" target="_blank">Admission Procedure</a>
                            <a href="https://www.admission.soa.ac.in/saat" target="_blank">SAAT</a>
                            <a href="https://www.admission.soa.ac.in/eligibility-criteria" target="_blank">Eligibility Criteria</a>
                            <a href="https://www.admission.soa.ac.in/fees-structure" target="_blank">Fee Structure</a>
                        </div>
                    </li>
                    <li>
                        <a href="#research">Research ▼</a>
                        <div class="dropdown">
                            <a href="https://www.research.soa.ac.in/research-centres" target="_blank">Research Centers</a>
                            <a href="https://www.research.soa.ac.in/research-programs" target="_blank">Research Programs</a>
                            <a href="https://www.research.soa.ac.in/thrust-areas" target="_blank">Publications</a>
                            <a href="https://www.research.soa.ac.in/research-labs" target="_blank">Research Labs</a>
                        </div>
                    </li>
                </ul>
                <a href="https://www.admission.soa.ac.in/" target="_blank" class="apply-btn">Apply Now</a>
            </div>
        </nav>
    </header>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Shaping Tomorrow's Leaders</h1>
                <p>Experience world-class education at one of India's premier universities. With over 25 years of excellence, SOA University offers comprehensive programs across multiple disciplines.</p>
                <div class="hero-actions">
                    <a href="https://www.admission.soa.ac.in/" target="_blank" class="hero-btn">Explore Programs →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Schools Section -->
     <section class="schools" id="academics">
    <div class="schools-container">
        <div class="section-header fade-in">
            <h2 class="section-title">Schools & Institutes</h2>
            <p class="section-subtitle">Discover our diverse range of schools offering world-class education across multiple disciplines with industry-leading faculty and cutting-edge facilities</p>
        </div>
        
        <div class="schools-grid">
            <?php foreach($schools as $school): ?>
            <div class="school-card fade-in">
                <h3><?php echo $school['name']; ?></h3>
                <p class="school-description"><?php echo $school['description']; ?></p>
                <div class="programs-section">
                    <div class="programs-label">Available Programs</div>
                    <div class="school-programs">
                        <?php foreach($school['programs'] as $program): ?>
                        <span class="program-tag"><?php echo $program; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="<?php echo $school['website_url']; ?>" class="school-link" target="_blank" rel="noopener noreferrer"><?php echo $school['link_text']; ?></a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
    <!-- Rankings & Achievements -->
    <section class="achievements" style="padding: 6rem 0;">
        <div style="max-width: 1400px; margin: 0 auto; padding: 0 2rem;">
            <div class="section-header fade-in" style="text-align: center; margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; font-weight: 700; color: black; margin-bottom: 1rem;">Rankings & Achievements</h2>
                <p style="font-size: 1.125rem; color: black; max-width: 600px; margin: 0 auto;">Recognition of our commitment to academic excellence and innovation</p>
            </div>
            <div class="rankings-container">
        <!-- NAAC Accreditation Card -->
        <div class="ranking-card naac-card">
            <div class="ranking-header">
                <img src="https://images.seeklogo.com/logo-png/45/1/naac-logo-png_seeklogo-455753.png" alt="NAAC Logo" style="height: 50px; width: auto; margin-right: 15px;">
                <div>
                    <div class="ranking-title">NAAC</div>
                    <div style="font-size: 10px; color: #888;">NATIONAL ASSESSMENT AND ACCREDITATION COUNCIL</div>
                </div>
            </div>
            
            <div class="main-rank">A++ Grade</div>
            <div class="rank-description">
                Re-accredited with <strong>A++ grade</strong> in 2022 (3rd Cycle). Consistently maintaining excellence with A/A+ grades across all three accreditation cycles since 2009.
            </div>
        </div>

        <!-- Times Higher Education World Reputation Rankings Card -->
        <div class="ranking-card times-card">
            <div class="ranking-header">
                <img src="https://www.timeshighereducation.com/sites/default/themes/custom/the_responsive/img/logo/logo-wur-2x.png" alt="THE World University Rankings Logo" style="height: 50px; width: auto;">
            </div>
            
            <div class="rank-description">
                SOA among only four Universities in India listed in <strong>THE World Reputation Rankings 2025</strong>.
            </div>
            
            <div class="sub-rankings">
                <div class="sub-rank">
                    <div class="sub-rank-number">401-500</div>
                    <div class="sub-rank-description">in Engineering by Times Higher Education Rankings</div>
                </div>
                
                <div class="sub-rank">
                    <div class="sub-rank-number">601-800</div>
                    <div class="sub-rank-description">in Computer Science by Times Higher Education Rankings</div>
                </div>
                
                <div class="sub-rank">
                    <div class="sub-rank-number">801-1000</div>
                    <div class="sub-rank-description">in World University Ranking by Times Higher Education Rankings</div>
                </div>
            </div>
        </div>

        <!-- Swachh Campus Card -->
        <div class="ranking-card swachh-card">
            <div class="ranking-header">
                <div>
                    <div class="ranking-title">SWACHH CAMPUS</div>
                    <div style="font-size: 10px; color: #888;">SWACHH BHARAT MISSION</div>
                </div>
            </div>
            
            <div class="main-rank">Ranked 3rd</div>
            <div class="rank-description">
                Ranked 3rd nationally for Swachh Campus by the Ministry of Education (2018) - the only institution from the state in the top 10.
            </div>
        </div>

        <!-- QS World University Rankings Card -->
        <div class="ranking-card qs-card">
            <div class="ranking-header">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbpKldtqcllwfgekNB1AQ4WWlCkWdlpOaZTg&s" alt="QS Rankings Logo" style="height: 50px; width: auto;">
            </div>
            
            <div class="sub-rankings">
                <div class="sub-rank">
                    <div class="sub-rank-number">64th</div>
                    <div class="sub-rank-description">in Southern Asia by QS Rankings</div>
                </div>
                
                <div class="sub-rank">
                    <div class="sub-rank-number">278th</div>
                    <div class="sub-rank-description">in Asia by QS Rankings</div>
                </div>
                
                <div class="sub-rank">
                    <div class="sub-rank-number">1201-1400</div>
                    <div class="sub-rank-description">bracket in World by Quacquarelli Symonds (QS) Rankings</div>
                </div>
            </div>
        </div>

        <!-- NIRF Rankings Card -->
        <div class="ranking-card nirf-card">
            <div class="ranking-header">
                <img src="https://upload.wikimedia.org/wikipedia/en/5/52/National_Institutional_Ranking_Framework_logo.png" alt="NIRF Logo" style="height: 50px; width: auto; margin-right: 15px;">
                <div>
                    <div class="ranking-title">NIRF INDIA RANKINGS 2024</div>
                    <div style="font-size: 10px; color: #888;">MINISTRY OF EDUCATION, GOVT. OF INDIA</div>
                </div>
            </div>
            
            <div class="main-rank">Multi-Category Rankings</div>
            <div class="rank-description">
                Ranked across 8 categories including <strong>14th in University</strong>, <strong>9th in Dental & Law</strong>, <strong>21st in Medical</strong>, and <strong>24th Overall</strong> by NIRF 2024.
            </div>
            
            <div class="sub-rankings">
                <div class="sub-rank">
                    <div class="sub-rank-number">Top 50</div>
                    <div class="sub-rank-description">Consistent rankings across University, Engineering, Medical, Dental, Law, Research, Management & Overall categories</div>
                </div>
            </div>
        </div>

        <!-- NABH & NABL Accreditation Card -->
        <div class="ranking-card nabh-card">
            <div class="ranking-header">
                <div>
                    <div class="ranking-title">NABH & NABL ACCREDITATION</div>
                    <div style="font-size: 10px; color: #888;">NATIONAL ACCREDITATION BOARD</div>
                </div>
            </div>
            
            <div class="main-rank">Dual Accreditation</div>
            <div class="rank-description">
                SUM Hospital has both <strong>NABH accreditation</strong> for the hospital and <strong>NABL accreditation</strong> for the Diagnostics laboratory.
            </div>
            
            <div class="sub-rankings">
                <div class="sub-rank">
                    <div class="sub-rank-number">NABH</div>
                    <div class="sub-rank-description">Hospital accreditation for quality healthcare services</div>
                </div>
                
                <div class="sub-rank">
                    <div class="sub-rank-number">NABL</div>
                    <div class="sub-rank-description">Laboratory accreditation for diagnostic services</div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </section>

    <!-- Academic Services -->
    <section class="academic-services">
        <div class="services-container">
            <div class="services-header">
                <h2 class="services-title">Academic Services Portal</h2>
                <p class="services-subtitle">Comprehensive digital gateway to essential university services, designed to support your academic journey and institutional engagement</p>
            </div>

            <div class="services-slider-wrapper">
                <div class="services-slider" id="servicesSlider">
                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/5bea9edd3e2d0973ae4b2dcb/e2e5a4b3-3689-46bc-a7ec-d90815132775/DSC_2436-1.jpg" alt="Admissions" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Admissions</h3>
                            <p class="service-description">Streamlined application process for undergraduate, postgraduate, and doctoral programs with comprehensive guidance and support throughout your academic journey.</p>
                            <a href="https://www.admission.soa.ac.in/" class="service-action" target="_blank">Apply Now</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/57713a8e2994cae381dd86fe/1704707750803-9HRY4AZKSY85SLEMYWZR/DSC_2295-1.jpg" alt="Academics" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Academics</h3>
                            <p class="service-description">Complete academic curriculum, course catalogs, syllabus details, and comprehensive regulatory framework governing all academic programs and requirements.</p>
                            <a href="https://www.soa.ac.in/academic-curriculum" class="service-action" target="_blank">View Curriculum</a>
                        </div>
                    </div>
                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/57713a8e2994cae381dd86fe/a60ac430-a84c-4235-9904-4ca1beca28bf/DSC_1250-1.jpg" alt="Scholarships" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Scholarships</h3>
                            <p class="service-description">Merit-based scholarships, need-based financial assistance, government schemes, and external funding opportunities for deserving and talented students.</p>
                            <a href="https://www.admission.soa.ac.in/scholarship-2025" class="service-action" target="_blank">Apply for Aid</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/57713a8e2994cae381dd86fe/1567595939375-JHT94BOI49TZWDDYD292/4G3A0012.jpg" alt="Research & Innovation" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Research & Innovation</h3>
                            <p class="service-description">Access to cutting-edge research publications, ongoing interdisciplinary projects, grant opportunities, and collaborative research initiatives with industry partners.</p>
                            <a href="https://www.research.soa.ac.in/" class="service-action" target="_blank">Explore Research</a>
                        </div>
                    </div>
                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/5bebbf4689c1729cf0139d2b/1645192531398-BAZDBYL89T7ZK7TOYV9H/SUB_5848.11.jpg?format=2500w" alt="Placements" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Placements</h3>
                            <p class="service-description">Comprehensive industry partnerships and career placement services connecting students with leading companies and organizations for successful professional outcomes.</p>
                            <a href="https://www.placements.soa.ac.in/" class="service-action" target="_blank">Explore Placements</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <img src="https://images.squarespace-cdn.com/content/v1/5bebbf4689c1729cf0139d2b/1645431973621-90SGUKQJRF3NUD8ZNJ62/RKM01686+-+Copy.JPG?format=2500w" alt="Work at SOA" class="service-image">
                        <div class="service-content">
                            <h3 class="service-title">Work at SOA</h3>
                            <p class="service-description">Faculty and administrative career opportunities, research positions, and professional development roles supporting our mission of academic excellence and institutional growth.</p>
                            <a href="https://www.soa.ac.in/careers" class="service-action" target="_blank">View Positions</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="slider-controls">
                <button class="slider-btn prev-btn" id="prevBtn">‹</button>
                <div class="slider-dots" id="sliderDots">
                    <span class="dot active" onclick="goToSlide(0)"></span>
                    <span class="dot" onclick="goToSlide(1)"></span>
                    <span class="dot" onclick="goToSlide(2)"></span>
                </div>
                <span class="slide-counter" id="slideCounter">1 / 3</span>
                <button class="slider-btn next-btn" id="nextBtn">›</button>
            </div>
        </div>
    </section>

    <!-- News & Events -->
    <section class="news-events">
        <div class="news-events-container">
            <div class="news-section">
                <h3>Latest News</h3>
                
                <div class="news-item">
                    <div class="news-date">January 15, 2025</div>
                    <div class="news-title">SOA University Signs MoU with Leading Tech Giants</div>
                    <div class="news-excerpt">Strategic partnerships established with major technology companies to enhance industry-academia collaboration and provide cutting-edge learning opportunities...</div>
                </div>
                
                <div class="news-item">
                    <div class="news-date">January 12, 2025</div>
                    <div class="news-title">Record-Breaking Placement Season 2024-25</div>
                    <div class="news-excerpt">SOA University achieves highest ever placement rates with students receiving offers from top multinational companies across various sectors...</div>
                </div>
                
                <div class="news-item">
                    <div class="news-date">January 10, 2025</div>
                    <div class="news-title">New Research Center for Sustainable Technology Inaugurated</div>
                    <div class="news-excerpt">State-of-the-art research facility focusing on renewable energy and environmental sustainability opens its doors to researchers and students...</div>
                </div>
                
                <div class="news-item">
                    <div class="news-date">January 8, 2025</div>
                    <div class="news-title">International Conference on Innovation in Healthcare</div>
                    <div class="news-excerpt">SOA's Institute of Medical Sciences hosts global experts to discuss breakthrough technologies in medical research and patient care...</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h4>Schools & Institutes</h4>
                    <a href="https://www.soa.ac.in/iter" target="_blank">Engineering & Technology</a>
                    <a href="https://www.ims.ac.in/" target="_blank">Medical Sciences & Public Health</a>
                    <a href="https://www.soa.ac.in/ibcs" target="_blank">Management</a>
                    <a href="https://www.soa.ac.in/snil" target="_blank">Law</a>
                    <a href="https://www.soa.ac.in/ias" target="_blank">Agricultural Sciences</a>
                    <a href="https://www.soa.ac.in/snc" target="_blank">Nursing</a>
                    <a href="https://www.soa.ac.in/sps" target="_blank">Pharmaceutical Sciences</a>
                    <a href="https://www.soa.ac.in/shm" target="_blank">Hotel Management</a>
                    <a href="https://www.soa.ac.in/ids" target="_blank">Dental Sciences</a>
                    <a href="https://www.soa.ac.in/ivsah" target="_blank">Veterinary Science</a>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="https://www.soa.ac.in/student-activities-1" target="_blank">Student Activities</a>
                    <a href="https://www.soa.ac.in/careers" target="_blank">Career Services</a>
                    <a href="https://www.soa.ac.in/library" target="_blank">Library Resources</a>
                    <a href="https://www.soa.ac.in/contact-us" target="_blank">Contact Directory</a>
                    <a href="https://www.youtube.com/watch?v=Bjp-vCBHB0E" target="_blank">Campus Tour</a>
                    <a href="https://www.soa.ac.in/online-fee-collection" target="_blank">Fee Payments</a>
                    <a href="https://soaportals.com/StudentPortalSOA/#/" target="_blank">Student Portal</a>
                    <a href="https://www.soa.ac.in/iter-news-and-events" target="_blank">News and Events</a>
                    <a href="https://www.soa.ac.in/grievance-cell" target="_blank">Grievance Cell</a>
                </div>
                
                <div class="footer-section">
                    <h4>Research & Innovation</h4>
                    <a href="https://www.research.soa.ac.in/research-centres" target="_blank">Research Centres</a>
                    <a href="https://www.research.soa.ac.in/research-labs" target="_blank">Research Laboratories</a>
                    <a href="https://www.research.soa.ac.in/research-programs" target="_blank">Research Programs</a>
                    <a href="https://www.research.soa.ac.in/thrust-areas" target="_blank">Thrust Areas</a>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Information</h4>
                    <div style="margin-bottom: 1rem;">
                        <strong>Main Campus</strong><br>
                        Kalinga Nagar, Bhubaneswar<br>
                        Odisha - 751003, India
                    </div>
                    <a href="tel:+91-674-2351777">Phone: +91-674-2351777</a>
                    <a href="mailto:info@soa.ac.in">Email: info@soa.ac.in</a>
                    <a href="https://www.admission.soa.ac.in/admission-helpline" target="_blank">Admission Helpline</a>
                    <a href="https://www.soa.ac.in/general-notifications/2018/3/30/anti-ragging-helpline" target="_blank">Anti Ragging Helpline</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Siksha 'O' Anusandhan University. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="slider.js"></script>
</body>
</html>