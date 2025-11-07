<?php
// Enable error reporting for development (disable in production)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Start session for any future authentication needs
session_start();

// Include required files
require_once 'classes/Works.php';

// Initialize Works class
$worksObj = new Works();

// Fetch all works
$works = $worksObj->getAllWorks();

// Blogs
require_once 'classes/Blog.php';

$blog = new Blog();
$recentPosts = $blog->getRecentPosts(3);

// Skills
require_once 'classes/Skills.php';

$skillsObj = new Skills();
$allSkills = $skillsObj->getAllSkills();

$skillsByCategory = $skillsObj->getSkillsByCategory();

session_start();

require_once 'classes/VisitorCounter.php';

// Track visitor
$visitorCounter = new VisitorCounter();
$visitorCounter->trackVisitor();

// Get stats for display
// $stats = $visitorCounter->getStats();
?>
<!doctype html>
<html data-n-head-ssr lang="en" data-n-head="%7B%22lang%22:%7B%22ssr%22:%22en%22%7D%7D">

<head>
    <title>Ruhban Abdullah | Software Engineer</title>
    <meta data-n-head="ssr" charset="utf-8">
    <meta data-n-head="ssr" name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description"content="Ruhban Abdullah is a Software Developer who enjoys exploring various technologies and building robust, scalable applications. He is currently working as a Software Developer, specializing in delivering innovative solutions.">
    <meta data-n-head="ssr" data-hid="og:description" property="og:description"
        content="Ruhban Abdullah is a Software Developer who enjoys exploring various technologies and building robust, scalable applications. He is currently working as a Software Developer, specializing in delivering innovative solutions.">
    <meta data-n-head="ssr" data-hid="twitter:description" name="twitter:description"
        content="Ruhban Abdullah is a Software Developer who enjoys exploring various technologies and building robust, scalable applications. He is currently working as a Software Developer, specializing in delivering innovative solutions.">
    <meta data-n-head="ssr" data-hid="charset" charset="utf-8">
    <meta data-n-head="ssr" data-hid="mobile-web-app-capable" name="mobile-web-app-capable" content="yes">
    <meta data-n-head="ssr" data-hid="apple-mobile-web-app-title" name="apple-mobile-web-app-title"
        content="Ruhban-portfolio">
    <meta data-n-head="ssr" data-hid="author" name="author" content="Ruhban Abdullah">
    <meta data-n-head="ssr" data-hid="og:type" name="og:type" property="og:type" content="website">
    <meta data-n-head="ssr" data-hid="og:site_name" name="og:site_name" property="og:site_name"
        content="Ruhban-portfolio">
    <meta data-n-head="ssr" data-hid="og:title" property="og:title" content="Ruhban – Software Developer/Engineer">
    <meta data-n-head="ssr" data-hid="og:image" property="og:image" content="https://developerruhban.com/Meta.jpg">
    <meta data-n-head="ssr" data-hid="twitter:image" property="twitter:image" content="https://developerruhban.com/Meta.jpg">
    <meta data-n-head="ssr" data-hid="og:url" property="og:url" content="https://developerruhban.com">
    <meta data-n-head="ssr" data-hid="twitter:card" name="twitter:card" content="summary_large_image">
    <link data-n-head="ssr" rel="icon" type="image/x-icon" href="favicon.ico">
    <link data-n-head="ssr" rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,300,400,600,700,800">
    <link data-n-head="ssr" rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Montserrat:400,700">
    <link data-n-head="ssr" data-hid="shortcut-icon" rel="shortcut icon" href="favicon.ico">
    <link data-n-head="ssr" rel="manifest" href="_nuxt/manifest.c8fc8ac1.json" data-hid="manifest">
    <script data-n-head="ssr" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script data-n-head="ssr" src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js"></script>
    <noscript data-n-head="ssr" id="sanitize" data-hid="sanitize">
        <style type="text/css">
            body {
                display: block !important;
                opacity: 1 !important
            }
        </style>
    </noscript>
    <link rel="preload" href="_nuxt/a06b481.js" as="script">
    <link rel="preload" href="_nuxt/09107db.js" as="script">
    <link rel="preload" href="_nuxt/b3a409e.js" as="script">
    <link rel="preload" href="_nuxt/36e60ee.js" as="script">
    <link rel="preload" href="_nuxt/1d203a6.js" as="script">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div data-server-rendered="true" id="__nuxt">
        
        <div id="__layout">
            <div class="home blog">
                <header id="control" data-v-0d783040>
                    <div id="side" data-v-0d783040>
                        <div id="logo" data-v-0d783040>
                            <h1 data-v-0d783040>
                                <a href="/" aria-current="page" class="nuxt-link-exact-active nuxt-link-active"
                                    data-v-0d783040>
                                    <!-- <img src="image data"
                                        alt="Ruhban" data-v-0d783040> -->
                                        <h1 title="Ruhban Abdullah">RUHBAN</h1>
                                </a>
                            </h1>
                            
                            <!-- <noscript data-v-0d783040>
                                <h4 class="sub" data-v-0d783040>Security Researcher</h4>
                            </noscript> -->
                            <!-- <h4 class="sub" id="typed">Security Researcher</h4> -->
                            <!-- Element to contain animated typing -->
                            <span style="font-size: 18px; color: #fff; text-transform: uppercase;" id="element" style="color: white;"></h4>

                            <!-- Load library from the CDN -->
                            <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
                            <script>
                                var typed = new Typed('#element', {
                                    strings: ['Software Engineer', 'Software Developer'],
                                    typeSpeed: 50,
                                    backSpeed: 25,  // Optional: speed of backspacing
                                    backDelay: 1000, // Optional: delay before starting to backspace
                                    loop: true,      // Enable looping
                                });
                            </script>
                        </div>
                        <nav id="nav" data-v-0d783040>
                            <ul class="regular" data-v-0d783040>
                                <li class="profile-nav" data-v-0d783040>
                                    <a href="#profile" data-v-0d783040>
                                        Profile<span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="skills-nav" data-v-0d783040>
                                    <a href="#skills" data-v-0d783040>
                                        Skills<span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="honors-nav" data-v-0d783040>
                                    <a href="#honors" data-v-0d783040>
                                        Honors<span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="works-nav" data-v-0d783040>
                                    <a href="#works" data-v-0d783040>
                                        Works<span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="blog-nav" data-v-0d783040>
                                    <a href="#blog" data-v-0d783040>
                                        Blog<span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="contact-nav" data-v-0d783040>
                                    <a href="#contact" data-v-0d783040>
                                        Contact<span data-v-0d783040></span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="mobile" data-v-0d783040>
                                <li class="profile-nav" data-v-0d783040>
                                    <a href="#profile" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="skills-nav" data-v-0d783040>
                                    <a href="#skills" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="honors-nav" data-v-0d783040>
                                    <a href="#honors" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="works-nav" data-v-0d783040>
                                    <a href="#works" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="blog-nav" data-v-0d783040>
                                    <a href="#blog" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                                <li class="contact-nav" data-v-0d783040>
                                    <a href="#contact" data-v-0d783040>
                                        <span data-v-0d783040></span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </header>
                <section id="main">
                    <div id="content">
                        <div>
                            <div id="profile" class="panel" data-v-0bd60c10>
                                <img id="photo" src="ruhban-BW.jpg" loading="lazy" alt="Ruhban Profile Image"
                                    data-v-0bd60c10>
                                <div class="box" data-v-0bd60c10>
                                    <div class="in" data-v-0bd60c10>
                                        <div class="one-half no-margin" data-v-0bd60c10>
                                            <h5 data-v-0bd60c10>Who Am I?</h5>

                                            I am a software engineer with expertise in the MERN stack (MongoDB,
                                            Express.js, React.js, Node.js) since 2019. I specialize in building
                                            scalable, high-performance web applications, android applications, ensuring
                                            efficient frontend-backend integration, optimized performance, and
                                            maintainable, robust architectures.

                                        </div>
                                        <div class="one-half no-margin column-last" data-v-0bd60c10>
                                            <h5 data-v-0bd60c10>Roaming Outside the Box</h5>
                                            I'm never satisfied with the current trends and fads flying around the
                                            web. Creativity, I believe will never progress unless we climb outside
                                            the confining box of simplemindedness.

                                                                                        <button class="info btn" onclick="window.location.href='https://developerruhban.com/ERD.pptx'">Download ERD</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
<div id="skills" class="panel box">
    <div class="in">
        <h2>Skills</h2>
        <div class="clearfix"></div>
        
        <?php foreach ($skillsByCategory as $category => $skills): ?>
            <div class="skill-category" style="margin-bottom: 30px;">
                <h3 style="font-size: 18px; margin-bottom: 15px; color: #333; border-bottom: 2px solid #0066cc; padding-bottom: 5px;">
                    <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <div class="skill-set">
                    <div class="card">
                        <?php foreach ($skills as $skill): ?>
                            <div class="item">
                                <img src="<?php echo htmlspecialchars($skill['icon_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="<?php echo htmlspecialchars($skill['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                <span><?php echo htmlspecialchars($skill['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
                            <div class="honors panel box">
                                <div id="honors" class="in">
                                    <h2>Achievements</h2>
                                    <div>
                                        <p>
                                            <i>List of my accomplishments. Tap or mouse
                                                hover on the thumbnail to know more</i>
                                        </p>
                                        <ul>
                                            <li data-v-839cce72>
                                                <div class="animation-view animation" data-v-839cce72>
                                                    <img src="_nuxt/img/Didac-certificate.jpg" alt="Issued By Didac"
                                                        data-v-839cce72>
                                                    <div class="mask" data-v-839cce72></div>
                                                    <div class="content" data-v-839cce72>
                                                        <h2 data-v-839cce72>International Exhibition Certificate</h2>
                                                        <p data-v-839cce72>Issued By Didac for participating in the 12th edition of Didac india, Where i showcased my IoT Based Project.
                                                        </p>
                                                        <button class="info btn" data-v-839cce72>
                                                            <a href="https://developerruhban.com"
                                                                data-v-839cce72>Read More</a>
                                                        </button>
                                                        
                                                        
                                                    </div>
                                                </div>
                                            </li>
<!-- 
                                            <li data-v-839cce72>
                                                <div class="animation-view animation" data-v-839cce72>
                                                    <img src="_nuxt/img/c999279.png" alt="Acknowledged By Intel"
                                                        data-v-839cce72>
                                                    <div class="mask" data-v-839cce72></div>
                                                    <div class="content" data-v-839cce72>
                                                        <h2 data-v-839cce72>Acknowledged By Intel</h2>
                                                        <p data-v-839cce72>Acknowledged by Intel for reporting critical
                                                            Security Vulnerability in Intel's infrastructure
                                                        </p>
                                                        <button class="info btn" data-v-839cce72>
                                                            <a href="https://dev.to/muhaddimu/acknowledgement-from-intel-3jml"
                                                                data-v-839cce72>Read More</a>
                                                        </button>
                                                        
                                                        
                                                    </div>
                                                </div>
                                            </li>

                                            <li data-v-839cce72>
                                                <div class="animation-view animation" data-v-839cce72>
                                                    <img src="_nuxt/img/45356e6.jpg" alt="Certificate of Completion"
                                                        data-v-839cce72>
                                                    <div class="mask" data-v-839cce72></div>
                                                    <div class="content" data-v-839cce72>
                                                        <h2 data-v-839cce72>Certificate of Completion</h2>
                                                        <p data-v-839cce72>This certificate verifies that I successfully
                                                            completed the course Practical Ethical Hacking as taught by
                                                            Heath Adams on Udemy.
                                                        </p>
                                                        <button class="info btn" data-v-839cce72>
                                                            <a href="https://www.udemy.com/certificate/UC-354d05db-77b8-43c1-85ff-aa06ef319023/"
                                                                data-v-839cce72>Read More</a>
                                                        </button>
                                                        
                                                        
                                                    </div>
                                                </div>
                                            </li> -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
      <!-- Dynamic Works Section -->
    <div class="honors panel box">
        <div id="works" class="in">
            <h2>Works</h2>
            <div>
                <p>
                    <i>
                        Here is the list of Projects I go through hours developing them,
                        excited to showcase. I can't list some personal projects due to some
                        privacy reasons See my
                        <a href="https://github.com/shahruhban01">GitHub</a>
                        for all the Open Source projects
                        <br>
                        See my works on <a href="https://github.com/shahruhban01">https://github.com/shahruhban01</a>
                    </i>
                </p>
                
                <ul>
                    <?php if (!empty($works)): ?>
                        <?php foreach ($works as $work): ?>
                            <li data-v-839cce72>
                                <div class="animation-view animation" data-v-839cce72>
                                    <img src="<?php echo htmlspecialchars($work['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                         alt="<?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?>" 
                                         data-v-839cce72>
                                    <div class="mask" data-v-839cce72></div>
                                    <div class="content" data-v-839cce72>
                                        <h2 data-v-839cce72><?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                        <p data-v-839cce72>
                                            <?php echo htmlspecialchars($work['description'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                        
                                        <?php if (!empty($work['project_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($work['project_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           target="_blank" 
                                           rel="noopener noreferrer" 
                                           data-v-839cce72>
                                            <!-- Link Icon SVG -->
                                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" class="info" data-v-839cce72>
                                                <g data-v-839cce72>
                                                    <rect id="canvas_background" fill="none" height="18" width="18" y="-1" x="-1" data-v-839cce72></rect>
                                                </g>
                                                <g data-v-839cce72>
                                                    <g id="svg_5" stroke="null" data-v-839cce72>
                                                        <path id="svg_3" stroke="null" fill="#FFFFFF"
                                                            d="m5.942546,4.061556c-1.870248,1.935038 -1.462126,5.146299 0.680214,6.568851c0.070589,0.046894 0.164502,0.03759 0.225136,-0.021648c0.451016,-0.440688 0.832558,-0.867543 1.166649,-1.410424c0.051112,-0.083057 0.019322,-0.190833 -0.066433,-0.237293c-0.326771,-0.177032 -0.651929,-0.508982 -0.834978,-0.859634l-0.000217,0.000124c-0.219274,-0.436625 -0.293926,-0.926068 -0.177838,-1.431545c0.000124,0.000031 0.000248,0.000062 0.000372,0.000062c0.13358,-0.647153 0.82834,-1.249148 1.358971,-1.805893c-0.001117,-0.000372 -0.002202,-0.000775 -0.003319,-0.001148l1.988135,-2.029167c0.792301,-0.808646 2.095539,-0.815314 2.896059,-0.014794c0.808615,0.79227 0.821982,2.102083 0.029712,2.910698l-1.204239,1.238355c-0.055733,0.057315 -0.073815,0.140931 -0.047732,0.216514c0.277271,0.804056 0.345473,1.937798 0.159664,2.794362c-0.00521,0.023974 0.024378,0.039668 0.041529,0.022144l2.562992,-2.615904c1.637297,-1.671072 1.623402,-4.391805 -0.03086,-6.046067c-1.688223,-1.688223 -4.43659,-1.674173 -6.107476,0.03117l-2.626076,2.680259c-0.003474,0.00366 -0.006761,0.007381 -0.010266,0.010979z"
                                                            class="active-path" data-v-839cce72></path>
                                                        <path id="svg_4" stroke="null" fill="#FFFFFF"
                                                            d="m10.734037,10.998892c-0.000031,0.000093 -0.000093,0.000186 -0.000124,0.000279c0.001644,-0.000682 0.003163,-0.001334 0.004807,-0.002047c0.523063,-0.956462 0.626032,-2.053421 0.380891,-3.122777l-0.001117,0.001148l-0.00121,-0.000527c-0.232765,-0.95243 -0.871451,-1.898192 -1.73887,-2.480493c-0.074621,-0.050089 -0.193811,-0.044289 -0.263687,0.01222c-0.439385,0.355273 -0.869466,0.810848 -1.15325,1.392219c-0.044568,0.091276 -0.011196,0.200913 0.076637,0.251901c0.329345,0.191206 0.626776,0.471144 0.825921,0.842793l0.00031,-0.000217c0.155198,0.262539 0.308131,0.760697 0.20907,1.295949c-0.000062,0 -0.000155,0 -0.000217,0c-0.092424,0.709647 -0.809049,1.360584 -1.378727,1.947134l0.000279,0.000279c-0.433647,0.443448 -1.536003,1.567235 -1.977404,2.018188c-0.79227,0.808615 -2.102083,0.821982 -2.910698,0.029712c-0.808615,-0.79227 -0.821982,-2.102083 -0.029712,-2.910698l1.207805,-1.242077c0.054741,-0.056292 0.07335,-0.138108 0.049003,-0.212761c-0.268184,-0.822851 -0.341658,-1.931037 -0.17238,-2.786639c0.004714,-0.02385 -0.024626,-0.039079 -0.041653,-0.02171l-2.524441,2.576546c-1.654076,1.688223 -1.640057,4.436869 0.031201,6.108096c1.68813,1.654014 4.422603,1.626069 6.076616,-0.06206c0.574609,-0.642749 3.034323,-2.920127 3.330947,-3.634457z"
                                                            class="active-path" data-v-839cce72></path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($work['github_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($work['github_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           target="_blank" 
                                           rel="noopener noreferrer" 
                                           data-v-839cce72>
                                            <!-- GitHub Icon SVG -->
                                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg" class="info" data-v-839cce72>
                                                <g data-v-839cce72>
                                                    <rect id="canvas_background" fill="none" height="18" width="18" y="-1" x="-1" data-v-839cce72></rect>
                                                </g>
                                                <g data-v-839cce72>
                                                    <path id="svg_2" stroke="null" fill="#FFFFFF"
                                                        d="m8,0.488806c-4.330302,0 -7.83765,3.448566 -7.83765,7.701797c0,3.4035 2.245487,6.289714 5.358993,7.307302c0.391883,0.072498 0.535573,-0.165897 0.535573,-0.370329c0,-0.182879 -0.006531,-0.667507 -0.009797,-1.309541c-2.180173,0.464381 -2.639982,-1.033264 -2.639982,-1.033264c-0.356613,-0.88892 -0.871939,-1.126662 -0.871939,-1.126662c-0.70996,-0.477444 0.054864,-0.467646 0.054864,-0.467646c0.787031,0.053557 1.200467,0.793562 1.200467,0.793562c0.698857,1.177607 1.834663,0.837322 2.282716,0.640728c0.070539,-0.498344 0.272358,-0.837322 0.496385,-1.029998c-1.740611,-0.192676 -3.57005,-0.854957 -3.57005,-3.805832c0,-0.840588 0.303709,-1.527689 0.806625,-2.066527c-0.088174,-0.194635 -0.352694,-0.977747 0.068579,-2.038442c0,0 0.656403,-0.206391 2.155354,0.789643c0.627012,-0.171122 1.293212,-0.25603 1.959413,-0.259949c0.6662,0.003919 1.332401,0.088827 1.959413,0.259949c1.489154,-0.996035 2.145557,-0.789643 2.145557,-0.789643c0.421274,1.060695 0.156753,1.843807 0.078377,2.038442c0.49965,0.538838 0.803359,1.225939 0.803359,2.066527c0,2.958713 -1.832051,3.609891 -3.575928,3.799301c0.274318,0.231211 0.529041,0.703429 0.529041,1.425146c0,1.030651 -0.009797,1.858829 -0.009797,2.108981c0,0.201819 0.137159,0.442827 0.538838,0.365757c3.135713,-1.011057 5.37924,-3.899231 5.37924,-7.297505c0,-4.253231 -3.509308,-7.701797 -7.83765,-7.701797z"
                                                        class="active-path" data-v-839cce72></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>
                            <p>No projects available at the moment. Check back soon!</p>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
<!-- Dynamic Blog Section -->
<div id="blog" class="panel box" data-v-5cfcf35b>
    <div class="in" data-v-5cfcf35b>
        <h2 data-v-5cfcf35b>Blog</h2>
        <p data-v-5cfcf35b>
            I believe that an effective way to learn something is by teaching
            others. I share everything I know about my field.
            <a href="/Newsletter" data-v-5cfcf35b>newsletter</a>.
        </p>

        <?php if (!empty($recentPosts)): ?>
            <div data-v-5cfcf35b>
                <?php foreach ($recentPosts as $post): ?>
                    <div class="post" data-v-5cfcf35b style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
                        <h3 class="post_title" data-v-5cfcf35b>
                            <a href="blog/<?php echo htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8'); ?>" 
                               data-v-5cfcf35b>
                                <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h3>
                        
                        <?php if (!empty($post['excerpt'])): ?>
                            <p style="color: #666; margin: 10px 0; line-height: 1.6;">
                                <?php echo htmlspecialchars(substr($post['excerpt'], 0, 150), ENT_QUOTES, 'UTF-8'); ?>...
                            </p>
                        <?php endif; ?>
                        
                        <div class="post_date" data-v-5cfcf35b style="display: flex; align-items: center; gap: 12px; color: #999; font-size: 14px;">
                            <span><?php echo date('F d, Y', strtotime($post['published_at'])); ?></span>
                            <span>•</span>
                            <span><?php echo Blog::calculateReadingTime($post['content']); ?> min read</span>
                            <span>•</span>
                            <span>👁️ <?php echo number_format($post['view_count']); ?> views</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div data-v-5cfcf35b>
                <p style="color: #999; font-style: italic;">No blog posts available yet.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="post-navigation" data-v-5cfcf35b style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
        <div class="alignleft older" data-v-5cfcf35b></div>
        <div class="alignright newer" data-v-5cfcf35b>
            <a href="blog/" style="color: #0066cc; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 6px;">
                View All Posts <span>→</span>
            </a>
        </div>
    </div>
</div>

                            
                            <div id="contact" class="panel box">
                                <div class="in">
                                    <h2>Contact</h2>
                                    <div class="two-fifths">
                                        <p>Please don’t hesitate to contact me for more information about
                                            my work. I will reply when I’m available.
                                        </p>
                                        <address>Email: <a href="mailto:info@developerruhban.com">info@developerruhban.com</a>
                                        </address>
                                        <ul id="social">
                                            <li class="facebook">
                                                <a href="https://facebook.com/shahruhban715" target="_blank">Facebook</a>
                                            </li>
                                            <li class="twitter">
                                                <a href="https://x.com/shahruhban_01" target="_blank">Twitter</a>
                                            </li>
                                            <li class="linkedin">
                                                <a href="https://www.linkedin.com/in/shahruhban"
                                                    target="_blank">LinkedIn</a>
                                            </li>
                                            <li class="github">
                                                <a href="https://github.com/shahruhban01" target="_blank">GitHub</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="three-fifths column-last">
                                        <form id="contact_form" method="POST"
                                            action="php/send_email.php">
                                            <input type="hidden" name="_next" value="https://developerruhban.com">
                                            <input name="_honey" style="display:none">
                                            <p>
                                                <label>Name</label>
                                                <input id="name" name="Name" autocomplete="off">
                                            </p>
                                            <p>
                                                <label>Email</label>
                                                <input id="email" autocomplete="off" name="Email">
                                            </p>
                                            <p>
                                                <label>Message</label>
                                                <textarea id="message" name="Message" autocomplete="off" rows="8"
                                                    cols="20"></textarea>
                                            </p>
                                            <button id="submit_button" class="btn">Send Message
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script src="_nuxt/a06b481.js" defer></script>
    <script src="_nuxt/1d203a6.js" defer></script>
    <script src="_nuxt/09107db.js" defer></script>
    <script src="_nuxt/b3a409e.js" defer></script>
    <script src="_nuxt/36e60ee.js" defer></script>
</body>

</html>