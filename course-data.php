<?php
// course-data.php

$courses = [
    'basic-computer' => [
        'title' => 'Basic Computer Course',
        'duration' => '3 Months',
        'description' => 'Learn the fundamentals of computers, including MS Office, Internet usage, and basic troubleshooting. Perfect for beginners.',
        'modules' => ['Computer Fundamentals', 'MS Word, Excel, PowerPoint', 'Internet & Email', 'Windows Operating System', 'Typing Master'],
        'image' => 'https://placehold.co/800x400/001d2e/FFF?text=Basic+Computer',
        'link' => 'course-basic-computer.php'
    ],
    'ms-excel' => [
        'title' => 'Microsoft Excel Training',
        'duration' => '1.5 Months',
        'description' => 'Master data organization, formulas, functions, and charts with our comprehensive Excel training.',
        'modules' => ['Interface & Navigation', 'Formulas & Functions', 'Charts & Graphs', 'Data Sorting & Filtering', 'Pivot Tables'],
        'image' => 'https://placehold.co/800x400/107c41/FFF?text=MS+Excel',
        'link' => 'course-ms-excel.php'
    ],
    'advance-excel' => [
        'title' => 'Advanced Excel Course',
        'duration' => '2-3 Months',
        'description' => 'Take your Excel skills to the next level with macros, VBA, advanced formulas, and data analysis techniques.',
        'modules' => ['Advanced Formulas (VLOOKUP, HLOOKUP)', 'Macros & VBA', 'Dashboard Creation', 'Data Validation', 'Power Query'],
        'image' => 'https://placehold.co/800x400/107c41/FFF?text=Advance+Excel',
        'link' => 'course-advance-excel.php'
    ],
    'quickbooks' => [
        'title' => 'QuickBooks Training',
        'duration' => '2 Months',
        'description' => 'Master accounting software for business management.',
        'modules' => ['Company Setup', 'Invoicing', 'Payroll', 'GST Reports'],
        'image' => 'https://placehold.co/800x400/2ca01c/FFF?text=QuickBooks',
        'link' => 'course-quickbooks.php'
    ],
    'ms-office' => [
        'title' => 'MS Office Automation',
        'duration' => '3 Months',
        'description' => 'Complete office automation course covering Word, Excel, PowerPoint.',
        'modules' => ['MS Word', 'MS Excel', 'MS PowerPoint', 'Internet'],
        'image' => 'https://placehold.co/800x400/d83b01/FFF?text=MS+Office',
        'link' => 'course-ms-office.php'
    ],
    'web-designing' => [
        'title' => 'Web Designing Course',
        'duration' => '6 Months',
        'description' => 'Learn to create stunning, responsive websites using the latest technologies. This course covers everything from layout to animation.',
        'modules' => ['HTML5 & Semantic Structure', 'CSS3 & Flexbox/Grid', 'Responsive Web Design', 'JavaScript Basics', 'Bootstrap / Tailwind CSS', 'Adobe Photoshop / Figma for UI Design'],
        'image' => 'https://placehold.co/800x400/e34f26/FFF?text=Web+Designing',
        'link' => 'course-web-designing.php'
    ],
    'java-training' => [
        'title' => 'Java Training Course',
        'duration' => '3 Months',
        'description' => 'Master Java programming from core to advanced.',
        'modules' => ['Core Java', 'OOPs', 'Spring Boot', 'Hibernate'],
        'image' => 'https://placehold.co/800x400/f8981d/FFF?text=Java',
        'link' => 'course-java-training.php'
    ],
    'computer-training' => [
        'title' => 'Computer Training',
        'duration' => '3-6 Months',
        'description' => 'Comprehensive computer skills training.',
        'modules' => ['Basics', 'Office Tools', 'Internet', 'Programming'],
        'image' => 'https://placehold.co/800x400/4facfe/FFF?text=Computer+Training',
        'link' => 'course-computer-training.php'
    ],
    'industrial-training' => [
        'title' => 'Industrial Training',
        'duration' => '6 Months',
        'description' => 'Live project training for students.',
        'modules' => ['Web Dev', 'Digital Marketing', 'Live Projects'],
        'image' => 'https://placehold.co/800x400/503296/FFF?text=Industrial+Training',
        'link' => 'course-industrial-training.php'
    ],
    'python' => [
        'title' => 'Python Programming',
        'duration' => '3 Months',
        'description' => 'Master Python, one of the most versatile and popular programming languages in the world. Ideal for Data Science and Web Development.',
        'modules' => ['Python Syntax & Variables', 'Control Flow (If/Else, Loops)', 'Functions & Modules', 'File Handling', 'OOP Concepts', 'Libraries (NumPy, Pandas basic)'],
        'image' => 'https://placehold.co/800x400/306998/FFF?text=Python',
        'link' => 'course-python.php'
    ],
    'full-stack-web-dev' => [
        'title' => 'Full Stack Web Development',
        'duration' => '6 Months',
        'description' => 'Become a complete developer capable of building both front-end and back-end of web applications using MERN stack.',
        'modules' => ['HTML/CSS/JS', 'React.js', 'Node.js', 'Express.js', 'MongoDB', 'REST APIs', 'Deployment'],
        'image' => 'https://placehold.co/800x400/61dbfb/FFF?text=Full+Stack',
        'link' => 'course-web-development.php'
    ],
    'ms-word' => [
        'title' => 'Microsoft Word Mastery',
        'duration' => '1 Month',
        'description' => 'Master document creation, formatting, and office correspondence.',
        'modules' => ['Document Formatting', 'Tables & Graphics', 'Mail Merge', 'Proofing Tools'],
        'image' => 'https://placehold.co/800x400/2b579a/FFF?text=MS+Word',
        'link' => 'course-ms-word.php'
    ],
    'ms-powerpoint' => [
        'title' => 'Microsoft PowerPoint Training',
        'duration' => '1 Month',
        'description' => 'Create professional presentations with animations and multimedia.',
        'modules' => ['Slide Design', 'Animations & Transitions', 'Multimedia Integration', 'Master Slides'],
        'image' => 'https://placehold.co/800x400/d24726/FFF?text=PowerPoint',
        'link' => 'course-ms-powerpoint.php'
    ],
    'digital-marketing' => [
        'title' => 'Digital Marketing Course',
        'duration' => '3 Months',
        'description' => 'Learn SEO, SEM, SMM, and Email Marketing to grow businesses online.',
        'modules' => ['SEO', 'Google Ads', 'Social Media Marketing', 'Email Marketing', 'Analytics'],
        'image' => 'https://placehold.co/800x400/f4b400/FFF?text=Digital+Marketing',
        'link' => 'course-digital-marketing.php'
    ],
    'seo' => [
        'title' => 'SEO Training Course',
        'duration' => '45 Days',
        'description' => 'Master Search Engine Optimization to rank websites on Google.',
        'modules' => ['On-Page SEO', 'Off-Page SEO', 'Technical SEO', 'Keyword Research'],
        'image' => 'https://placehold.co/800x400/4285f4/FFF?text=SEO',
        'link' => 'course-seo-training.php'
    ],
    'google-ads' => [
        'title' => 'Google Ads Course',
        'duration' => '1 Month',
        'description' => 'Learn to create and manage profitable Google Ads campaigns.',
        'modules' => ['Campaign Setup', 'Keyword Targeting', 'Bidding Strategies', 'Ad Copywriting'],
        'image' => 'https://placehold.co/800x400/0f9d58/FFF?text=Google+Ads',
        'link' => 'course-google-ads.php'
    ],
    'tally' => [
        'title' => 'Tally Prime with GST',
        'duration' => '2 Months',
        'description' => 'Complete Tally training including GST, payroll, and inventory management.',
        'modules' => ['Company Creation', 'Ledgers & Vouchers', 'GST Filing', 'Inventory Management'],
        'image' => 'https://placehold.co/800x400/fdb813/FFF?text=Tally',
        'link' => 'course-tally.php'
    ],
    'accounting' => [
        'title' => 'Accounting Course',
        'duration' => '3 Months',
        'description' => 'Combined manual and computerized accounting training.',
        'modules' => ['Journal Entries', 'Balance Sheet', 'PnL', 'Taxation', 'Banking'],
        'image' => 'https://placehold.co/800x400/2c3e50/FFF?text=Accounting',
        'link' => 'course-accounting.php'
    ],

    'tally-erp-9' => [
        'title' => 'Tally ERP 9 Training',
        'duration' => '1.5 Months',
        'description' => 'Training on the classic Tally ERP 9 software.',
        'modules' => ['Accounting Vouchers', 'Inventory Vouchers', 'VAT/CST Concepts', 'Reports'],
        'image' => 'https://placehold.co/800x400/8e44ad/FFF?text=Tally+ERP+9',
        'link' => 'course-tally-erp-9.php'
    ],
    'photoshop' => [
        'title' => 'Adobe Photoshop Course',
        'duration' => '1.5 Months',
        'description' => 'Master image editing, retouching, and graphic design.',
        'modules' => ['Layers & Masks', 'Selection Tools', 'Color Correction', 'Photo Retouching'],
        'image' => 'https://placehold.co/800x400/31a8ff/FFF?text=Photoshop',
        'link' => 'course-photoshop.php'
    ],
    'corel-draw' => [
        'title' => 'CorelDRAW Course',
        'duration' => '1.5 Months',
        'description' => 'Learn vector graphics design for print and web.',
        'modules' => ['Vector Illustration', 'Logo Design', 'Brochures & Flyers', 'Print Prep'],
        'image' => 'https://placehold.co/800x400/66cc33/FFF?text=CorelDRAW',
        'link' => 'course-corel-draw.php'
    ],
    'graphic-designing' => [
        'title' => 'Graphic Designing Course',
        'duration' => '3 Months',
        'description' => 'Comprehensive course covering Photoshop, CorelDRAW, and design principles.',
        'modules' => ['Color Theory', 'Typography', 'Layout Design', 'Brand Identity', 'Portfolio Building'],
        'image' => 'https://placehold.co/800x400/ff0099/FFF?text=Graphic+Design',
        'link' => 'course-graphic-designing.php'
    ],
    'video-editing' => [
        'title' => 'Video Editing Course',
        'duration' => '2 Months',
        'description' => 'Professional video editing with Premiere Pro and After Effects.',
        'modules' => ['Timeline Editing', 'Transitions & Effects', 'Audio Mixing', 'Color Grading'],
        'image' => 'https://placehold.co/800x400/9933cc/FFF?text=Video+Editing',
        'link' => 'course-video-editing.php'
    ],
    'c-language' => [
        'title' => 'C Language Course',
        'duration' => '1 Month',
        'description' => 'Build a strong programming foundation with C.',
        'modules' => ['Syntax & Variables', 'Control Structures', 'Arrays & Pointers', 'File Handling'],
        'image' => 'https://placehold.co/800x400/283593/FFF?text=C+Language',
        'link' => 'course-c-language.php'
    ],
    'cpp' => [
        'title' => 'C++ Training Course',
        'duration' => '1.5 Months',
        'description' => 'Object-oriented programming mastery with C++.',
        'modules' => ['OOPs Concepts', 'Classes & Objects', 'Inheritance', 'STL'],
        'image' => 'https://placehold.co/800x400/00599c/FFF?text=C++',
        'link' => 'course-cpp.php'
    ],
    'php' => [
        'title' => 'PHP Web Development',
        'duration' => '2 Months',
        'description' => 'Server-side web development with PHP and MySQL.',
        'modules' => ['Core PHP', 'Form Handling', 'Sessions & Cookies', 'Database Connectivity'],
        'image' => 'https://placehold.co/800x400/777bb4/FFF?text=PHP',
        'link' => 'course-php.php'
    ],
    'programming-language' => [
        'title' => 'Programming Fundamentals',
        'duration' => '1 Month',
        'description' => 'Understand the core logic of programming independent of syntax.',
        'modules' => ['Algorithms', 'Flowcharts', 'Pseudocode', 'Logic Building'],
        'image' => 'https://placehold.co/800x400/607d8b/FFF?text=Programming',
        'link' => 'course-programming-language.php'
    ],
    'coding' => [
        'title' => 'Coding Course',
        'duration' => '3 Months',
        'description' => 'Learn to code from scratch with Python and Web basics.',
        'modules' => ['Intro to Coding', 'Python Basics', 'Web Basics', 'Simple Projects'],
        'image' => 'https://placehold.co/800x400/ff9800/FFF?text=Coding',
        'link' => 'course-coding.php'
    ],
    '45-days-training' => [
        'title' => '45 Days Industrial Training',
        'duration' => '45 Days',
        'description' => 'Intensive short-term training for students.',
        'modules' => ['Web', 'Programming', 'Marketing', 'Project Work'],
        'image' => 'https://placehold.co/800x400/ff4081/FFF?text=45+Days',
        'link' => 'course-45-days-training.php'
    ],

    'ml-ai' => [
        'title' => 'Certificate Course Program in ML & AI',
        'duration' => '3-6 Months',
        'description' => 'Master Machine Learning and Artificial Intelligence with Python, Deep Learning, and Neural Networks.',
        'modules' => ['Python for ML', 'ML Algorithms', 'Neural Networks', 'NLP', 'Computer Vision', 'AI Deployment'],
        'image' => 'https://placehold.co/800x400/4facfe/FFF?text=ML+AI',
        'link' => 'course-ml-ai.php'
    ],
    'cyber-security' => [
        'title' => 'Certificate Course in Cyber Security',
        'duration' => '3-6 Months',
        'description' => 'Master Ethical Hacking, Network Defense, and Cyber Forensics with hands-on practice in professional labs.',
        'modules' => ['Networking', 'Linux Security', 'Vulnerability Assessment', 'Web App Tech', 'Digital Forensics'],
        'image' => 'https://placehold.co/800x400/4facfe/FFF?text=Cyber+Security',
        'link' => 'course-cyber-security.php'
    ],
    'generative-ai' => [
        'title' => 'Advance Generative AI Course',
        'duration' => '3-6 Months',
        'description' => 'Master the future of AI creativity with ChatGPT, Midjourney, DALL·E, and Hugging Face frameworks.',
        'modules' => ['Prompt Engineering', 'Image & Video Gen', 'Text & Code Gen', 'Custom AI Models', 'AI Automation'],
        'image' => 'https://placehold.co/800x400/4facfe/FFF?text=Generative+AI',
        'link' => 'course-generative-ai.php'
    ],
    'cloud-devops' => [
        'title' => 'Professional Certificate Program in Cloud Computing and DevOps',
        'duration' => '3-6 Months',
        'description' => 'Master AWS, Azure, GCP, Docker, Kubernetes, and Jenkins to power modern IT infrastructure.',
        'modules' => ['Cloud Platforms', 'DevOps Principles', 'Containerization', 'IaC', 'CI/CD Pipelines'],
        'image' => 'https://placehold.co/800x400/ffd700/333?text=Cloud+%26+DevOps',
        'link' => 'course-cloud-devops.php'
    ],
    'ai-datascience' => [
        'title' => 'Advance Certificate Course in AI and Data Science',
        'duration' => '3-6 Months',
        'description' => 'Master Machine Learning, Deep Learning, and Data Analytics with Python, TensorFlow, and Power BI.',
        'modules' => ['Python for AI', 'ML Algorithms', 'Deep Learning', 'Big Data Analytics', 'Data Visualization'],
        'image' => 'https://placehold.co/800x400/4facfe/FFF?text=AI+%26+Data+Science',
        'link' => 'course-ai-datascience.php'
    ],
    'ml-dl' => [
        'title' => 'Certificate Course in Machine Learning and Deep Learning',
        'duration' => '3-6 Months',
        'description' => 'Master neural networks, predictive algorithms, and AI model deployment with TensorFlow and Keras.',
        'modules' => ['Python for ML', 'ML Algorithms', 'Neural Networks', 'Model Deployment', 'AI Ethics'],
        'image' => 'https://placehold.co/800x400/ffd700/333?text=ML+%26+Deep+Learning',
        'link' => 'course-ml-dl.php'
    ],
    'cybersecurity-hacking' => [
        'title' => 'Advanced Program in Cybersecurity and Ethical Hacking',
        'duration' => '3-6 Months',
        'description' => 'Master penetration testing, network security, and digital forensics to protect the digital future.',
        'modules' => ['Ethical Hacking', 'Penetration Testing', 'Network Security', 'Digital Forensics', 'Cloud Security'],
        'image' => 'https://placehold.co/800x400/ff4d4d/FFF?text=Cybersecurity+%26+Hacking',
        'link' => 'course-cybersecurity-hacking.php'
    ],
    'default' => [
        'title' => 'Course Details',
        'duration' => 'Flexible',
        'description' => 'Contact us for more details about this course. We offer comprehensive training with expert guidance.',
        'modules' => ['Introduction', 'Core Concepts', 'Advanced Topics', 'Practical Projects', 'Certification'],
        'image' => 'https://placehold.co/800x400/222/FFF?text=TechCADD+Course'
    ]
];

function getCourseData($slug) {
    global $courses;
    return isset($courses[$slug]) ? $courses[$slug] : $courses['default'];
}
?>

