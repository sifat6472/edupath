<?php
/**
 * Database Seeder — EduPath
 * Realistic real-world data
 */

$pdo = \App\Core\Database::getInstance()->pdo();

// === USERS ===
$users = [
    ['Nafis Islam', 'nafis@edupath.com', password_hash('password', PASSWORD_DEFAULT), 'student', '+8801712345678'],
    ['Admin User', 'admin@edupath.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin', '+8801987654321'],
    ['Dr. Sarah Ahmed', 'sarah.ahmed@mit.edu', password_hash('professor', PASSWORD_DEFAULT), 'professor', '+1617000001'],
    // Demo student accounts so admin has data to track
    ['Ayesha Rahman', 'ayesha@example.com', password_hash('password', PASSWORD_DEFAULT), 'student', '+8801711111111'],
    ['Rohan Hasan', 'rohan@example.com', password_hash('password', PASSWORD_DEFAULT), 'student', '+8801722222222'],
    ['Fatima Khan', 'fatima@example.com', password_hash('password', PASSWORD_DEFAULT), 'student', '+8801733333333'],
    ['Tahmid Karim', 'tahmid@example.com', password_hash('password', PASSWORD_DEFAULT), 'student', '+8801744444444'],
];
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)");
foreach ($users as $u) $stmt->execute($u);

// === UNIVERSITIES (real-world) ===
$universities = [
    ['Massachusetts Institute of Technology', 'USA', 'Cambridge, MA', 1, 'mit.edu', 'World-leading research university in science and engineering.'],
    ['Stanford University', 'USA', 'Stanford, CA', 2, 'stanford.edu', 'Premier private research university known for innovation.'],
    ['University of Cambridge', 'UK', 'Cambridge', 3, 'cam.ac.uk', 'Historic university with world-class academic reputation.'],
    ['University of Oxford', 'UK', 'Oxford', 4, 'ox.ac.uk', 'Oldest university in the English-speaking world.'],
    ['Harvard University', 'USA', 'Cambridge, MA', 5, 'harvard.edu', 'Ivy League institution recognized globally.'],
    ['ETH Zurich', 'Switzerland', 'Zurich', 6, 'ethz.ch', 'Leading technical and natural sciences university in Europe.'],
    ['National University of Singapore', 'Singapore', 'Singapore', 7, 'nus.edu.sg', 'Top university in Asia for research and education.'],
    ['University of Toronto', 'Canada', 'Toronto', 8, 'utoronto.ca', 'Premier Canadian research-intensive university.'],
    ['United International University', 'Bangladesh', 'Dhaka', 100, 'uiu.ac.bd', 'Leading private university in Bangladesh.'],
    ['Technical University of Munich', 'Germany', 'Munich', 12, 'tum.de', 'Top European technical university with strong industry ties.'],
    ['University of Melbourne', 'Australia', 'Melbourne', 14, 'unimelb.edu.au', 'Australia\'s top-ranked research university.'],
    ['KTH Royal Institute of Technology', 'Sweden', 'Stockholm', 20, 'kth.se', 'Sweden\'s largest technical research and learning institution.'],
    ['Tsinghua University', 'China', 'Beijing', 11, 'tsinghua.edu.cn', 'One of China\'s most prestigious research universities.'],
    ['Seoul National University', 'South Korea', 'Seoul', 22, 'snu.ac.kr', 'Top national research university in South Korea.'],
    ['BRAC University', 'Bangladesh', 'Dhaka', 130, 'bracu.ac.bd', 'Leading private research university in Bangladesh.'],
    ['Bangladesh University of Engineering and Technology', 'Bangladesh', 'Dhaka', 110, 'buet.ac.bd', 'Premier engineering university of Bangladesh.'],
];
$stmt = $pdo->prepare("INSERT INTO universities (name, country, city, ranking, website, description) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($universities as $u) $stmt->execute($u);

// === PROGRAMS ===
$programs = [
    [1, 'MSc Computer Science', 'Masters', 'Computer Science', '2 years', 55000, 'Cambridge, MA, USA', '2026-04-15', 60,
     "MIT's master's program advances scholarly study in fields like science, engineering, management, and architecture.",
     "Bachelor's degree; Strong academic background; Statement of purpose; English proficiency", 1],
    [1, 'MSc Bio Informatics', 'Masters', 'Bio Informatics', '2 years', 56000, 'Cambridge, MA, USA', '2026-05-20', 40,
     "Interdisciplinary program blending biology, computer science, and data analytics.",
     "Bachelor's in life sciences or CS; GRE recommended; Statement of purpose", 1],
    [1, 'MSc Software Engineering', 'Masters', 'Software Engineering', '1 year', 55000, 'Cambridge, MA, USA', '2026-06-10', 50,
     "Hands-on engineering program focusing on building production-grade software systems.",
     "Bachelor's in CS or related; Programming portfolio; English proficiency", 1],
    [2, 'MSc Artificial Intelligence', 'Masters', 'Artificial Intelligence', '2 years', 58000, 'Stanford, CA, USA', '2026-04-30', 45,
     "Stanford's AI program at the cutting edge of machine learning, deep learning, and robotics.",
     "Strong math and CS background; Research experience preferred", 1],
    [3, 'MPhil Computer Science', 'Masters', 'Computer Science', '1 year', 38000, 'Cambridge, UK', '2026-05-01', 30,
     "Research-focused MPhil at the historic University of Cambridge.",
     "First-class undergraduate degree; Research proposal; IELTS 7.5+", 0],
    [6, 'MSc Data Science', 'Masters', 'Data Science', '2 years', 1500, 'Zurich, Switzerland', '2026-03-15', 35,
     "ETH's Data Science program combines statistics, machine learning, and large-scale computation.",
     "Bachelor's in CS, Math, or Engineering; Strong analytical background", 1],
    [9, 'MSc Computer Science & Engineering', 'Masters', 'Computer Science', '2 years', 4500, 'Dhaka, Bangladesh', '2026-08-15', 40,
     "Industry-aligned MSc with focus on software engineering, data science, and cybersecurity.",
     "Bachelor's in CSE or related; CGPA 3.0+; English proficiency", 1],
    [9, 'MBA in Technology Management', 'Masters', 'Business', '18 months', 5500, 'Dhaka, Bangladesh', '2026-09-30', 60,
     "MBA designed for tech professionals combining management theory with technical leadership.",
     "Bachelor's degree; 2+ years work experience; CGPA 2.75+", 1],
    [10, 'MSc Informatics', 'Masters', 'Informatics', '2 years', 0, 'Munich, Germany', '2026-05-31', 80,
     "Tuition-free MSc at TUM covering AI, software engineering, and theoretical CS.",
     "Bachelor's in CS or Math; German or English proficiency", 1],
    [11, 'Master of Information Systems', 'Masters', 'Information Systems', '2 years', 42000, 'Melbourne, Australia', '2026-10-31', 50,
     "Industry-focused IS program with strong career outcomes.",
     "Bachelor's in IT or related; IELTS 6.5+", 1],
    [12, 'MSc Machine Learning', 'Masters', 'Machine Learning', '2 years', 0, 'Stockholm, Sweden', '2026-01-15', 30,
     "Tuition-free for EU students; world-renowned ML research program.",
     "Bachelor's in CS, Math, or Engineering; Strong programming background", 1],
    [15, 'MSc Computer Science', 'Masters', 'Computer Science', '2 years', 5000, 'Dhaka, Bangladesh', '2026-07-30', 35,
     "Research-oriented MSc at one of Bangladesh's top universities.",
     "Bachelor's in CSE; CGPA 3.0+; Statement of purpose", 1],
    [16, 'MSc Computer Science & Engineering', 'Masters', 'Computer Science', '2 years', 3500, 'Dhaka, Bangladesh', '2026-08-20', 30,
     "Highly competitive MSc at Bangladesh's premier engineering university.",
     "Bachelor's in CSE or related; Strong academic record", 0],
];
$stmt = $pdo->prepare("INSERT INTO programs (university_id, title, degree_level, field, duration, tuition_fee, location, application_deadline, intake_size, overview, requirements, scholarship_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($programs as $p) $stmt->execute($p);

// === SCHOLARSHIPS (real ones) ===
$scholarships = [
    ['Fulbright Foreign Student Program', 'U.S. Department of State', 'United States', 'Full Tuition + Living Expenses', '2026-02-15', 'Graduate', 'Merit Based',
     "Open to international students worldwide with strong academic background.",
     "Prestigious U.S. government program for international students.",
     "Full tuition, Living stipend, Travel, Health insurance",
     "Bachelor's degree; Strong academic record; English proficiency; Statement of purpose; Letters of recommendation"],
    ['Chevening Scholarship', 'UK Government (FCDO)', 'United Kingdom', 'Full Tuition + Stipend', '2026-11-02', 'Masters', 'Government',
     "Open to citizens of Chevening-eligible countries with leadership potential.",
     "UK government scholarships for emerging global leaders.",
     "Full tuition, Monthly stipend, Travel costs, Networking",
     "Undergraduate degree; 2 years work experience; Apply to 3 UK universities"],
    ['DAAD Scholarship', 'German Academic Exchange Service', 'Germany', '€934/month + Tuition', '2026-10-31', 'Graduate', 'Merit Based',
     "International students seeking masters or doctoral studies in Germany.",
     "DAAD scholarships for graduate studies at German universities.",
     "Monthly stipend, Travel allowance, Health insurance, Tuition coverage",
     "Bachelor's degree; German or English proficiency; Research proposal for PhD"],
    ['Rhodes Scholarship', 'Rhodes Trust', 'United Kingdom', 'Full Tuition + Stipend', '2026-09-30', 'Graduate', 'Merit Based',
     "Outstanding students worldwide for postgraduate study at Oxford.",
     "The oldest and most celebrated international fellowship award.",
     "Full Oxford tuition, Annual stipend, Travel costs, Networking",
     "Strong academic record; Leadership qualities; Age 18-28"],
    ['Knight-Hennessy Scholars', 'Stanford University', 'United States', 'Full Funding', '2026-10-12', 'Graduate', 'Merit Based',
     "Global leaders pursuing graduate studies at Stanford.",
     "Provides full funding for up to three years at Stanford.",
     "Full tuition, Stipend, Travel grants, Leadership programming",
     "Bachelor's degree within last 7 years; Apply to Stanford grad program"],
    ['Stipendium Hungaricum', 'Hungarian Government', 'Hungary', 'Full Tuition + Stipend', '2026-01-15', 'Graduate', 'Government',
     "Bangladeshi and other partner-country students. Generous government program.",
     "Hungarian government scholarship for international students at any level.",
     "Full tuition waiver, Monthly stipend, Accommodation contribution, Medical insurance",
     "Citizenship of partner country; Strong academic record; Language proficiency"],
    ['DSU Scholarship (Italy)', 'Italian Regional Authority (DSU)', 'Italy', '€5,000–€7,000/year + Free Tuition', '2026-09-30', 'Graduate', 'Need Based',
     "International students enrolling in Italian public universities.",
     "Need-based scholarship covering Italian study costs at public universities.",
     "Tuition waiver, Annual stipend, Free accommodation, Subsidized meals",
     "Family income below threshold; Admission to Italian public university"],
    ['Erasmus Mundus Joint Masters', 'European Commission', 'Europe (Multiple)', '€1,400/month + Tuition', '2026-01-13', 'Masters', 'Merit Based',
     "Students pursuing joint masters across multiple EU universities.",
     "Two-year masters across European universities with full funding.",
     "Full tuition, Monthly stipend, Travel allowance, Insurance",
     "Bachelor's degree; Strong academics; English proficiency; Apply to a joint program"],
    ['MEXT Scholarship', 'Japanese Government', 'Japan', 'Full Tuition + ¥143,000/month', '2026-05-31', 'Graduate', 'Government',
     "International students for undergraduate, masters, and doctoral studies in Japan.",
     "Japanese government scholarship covering full study costs.",
     "Tuition, Monthly stipend, Travel airfare, No bond requirement",
     "Under 35 years old; Strong academic record; Japanese or English proficiency"],
    ['Commonwealth Scholarship', 'Commonwealth Scholarship Commission', 'United Kingdom', 'Full Tuition + Stipend', '2026-10-18', 'Masters', 'Government',
     "Citizens of Commonwealth developing countries with leadership potential.",
     "Funding for masters and PhD study in the UK.",
     "Tuition, Living allowance, Return airfare, Thesis grant",
     "Citizenship of an eligible Commonwealth country; Bachelor's degree; 2.1 or above"],
    ['Australia Awards Scholarship', 'Australian Government', 'Australia', 'Full Tuition + AUD$30,000/year', '2026-04-30', 'Graduate', 'Government',
     "Students from partner countries (including Bangladesh) for study in Australia.",
     "Comprehensive scholarship from the Australian government.",
     "Tuition, Living allowance, Travel, Health insurance",
     "Citizenship of eligible country; Bachelor's degree; IELTS 6.5+"],
    ['Vanier Canada Graduate Scholarship', 'Government of Canada', 'Canada', 'CAD$50,000/year for 3 years', '2026-11-01', 'Doctoral', 'Merit Based',
     "Top doctoral students for studies in Canada.",
     "Canada's most prestigious doctoral scholarship.",
     "Annual stipend for 3 years, Research expenses covered",
     "Strong research proposal; Nominated by a Canadian university"],
    ['Swiss Government Excellence Scholarship', 'Swiss Confederation', 'Switzerland', 'CHF 1,920/month + Fees', '2025-12-01', 'Graduate', 'Government',
     "Foreign students pursuing research or PhD in Switzerland.",
     "Promotes international exchange and research at Swiss universities.",
     "Monthly stipend, Tuition exemption, Health insurance",
     "Master's degree (or equivalent); Strong research proposal"],
    ['Singapore International Graduate Award', 'Singapore Government / A*STAR', 'Singapore', 'Full Tuition + S$24,000/year', '2026-06-01', 'Doctoral', 'Merit Based',
     "International students for PhD in science and engineering at top Singapore universities.",
     "Funded PhD opportunity for global research talent.",
     "Tuition, Monthly stipend, Settling-in allowance, Conference allowance",
     "Bachelor's with first class honors; Research aptitude"],
    ['Schwarzman Scholars', 'Schwarzman Scholars Foundation', 'China', 'Full Tuition + Stipend', '2026-09-15', 'Masters', 'Merit Based',
     "One-year master\'s in Global Affairs at Tsinghua University.",
     "Prestigious leadership program based at Tsinghua University.",
     "Tuition, Accommodation, Travel, Stipend, Personal computer",
     "Bachelor's degree; Under 29 years; Strong leadership"],
    ['UIU Merit Scholarship', 'United International University', 'Bangladesh', '25-100% Tuition Waiver', '2026-08-15', 'Undergraduate', 'Merit Based',
     "UIU students with strong academic records.",
     "Internal merit-based scholarship for outstanding UIU students.",
     "Tuition waiver (25%-100%), Recognition certificate",
     "Strong HSC/A-Level results; CGPA 3.5+ each semester"],
];
$stmt = $pdo->prepare("INSERT INTO scholarships (name, provider, country, award_amount, deadline, study_level, scholarship_type, eligibility, description, benefits, requirements) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($scholarships as $s) $stmt->execute($s);

// === PROFESSORS ===
$professors = [
    [3, 1, 'Dr. Sarah Ahmed', 'Professor of Computer Science', 'EECS', 'sarah.ahmed@mit.edu', 'Machine Learning, AI ethics', 156, 1, 'Leading researcher in ML fairness with 15+ years of experience.'],
    [null, 1, 'Dr. James Chen', 'Associate Professor', 'EECS', 'jchen@mit.edu', 'Computer Vision, Deep Learning', 98, 1, 'Working on cutting-edge computer vision applications.'],
    [null, 1, 'Dr. Maria Rodriguez', 'Professor', 'EECS', 'mrodriguez@mit.edu', 'Robotics, Autonomous Systems', 142, 0, 'Researcher in autonomous robotics and human-robot interaction.'],
    [null, 2, 'Dr. Robert Kim', 'Professor of Computer Science', 'CS Department', 'rkim@stanford.edu', 'Natural Language Processing', 187, 1, 'NLP and large language model researcher.'],
    [null, 2, 'Dr. Emily Watson', 'Assistant Professor', 'CS Department', 'ewatson@stanford.edu', 'Reinforcement Learning', 67, 1, 'RL applications in real-world systems.'],
    [null, 3, 'Dr. Alan Turing II', 'Professor', 'Computer Lab', 'aturing@cam.ac.uk', 'Theoretical CS, Quantum Computing', 211, 1, 'Quantum computing pioneer at Cambridge.'],
    // UIU professors
    [null, 9, 'Dr. Salekul Islam', 'Professor & Head', 'CSE', 'salekul@cse.uiu.ac.bd', 'Computer Networks, Cybersecurity', 89, 1, 'Head of CSE at UIU. Cybersecurity and network security expert.'],
    [null, 9, 'Dr. Mohammad Nurul Huda', 'Professor', 'CSE', 'mnh@cse.uiu.ac.bd', 'Speech Processing, Natural Language Processing', 72, 1, 'Researcher in Bangla speech recognition and NLP.'],
    [null, 9, 'Dr. Khondaker A. Mamun', 'Professor', 'CSE', 'mamun@cse.uiu.ac.bd', 'AI in Healthcare, Bioinformatics', 105, 1, 'Founder of AIMS Lab. AI applications in healthcare.'],
    [null, 9, 'Dr. Dewan Md. Farid', 'Professor', 'CSE', 'dewanfarid@cse.uiu.ac.bd', 'Data Mining, Machine Learning', 130, 1, 'Data mining and machine learning researcher.'],
    [null, 9, 'Dr. Suman Ahmmed', 'Associate Professor', 'CSE', 'suman@cse.uiu.ac.bd', 'Distributed Systems, IoT', 45, 1, 'Distributed systems and IoT applications.'],
    // BRAC University
    [null, 15, 'Dr. Md. Khalilur Rhaman', 'Professor', 'CSE', 'khalilur@bracu.ac.bd', 'Robotics, Machine Learning', 78, 1, 'Robotics researcher at BRAC University.'],
    [null, 15, 'Dr. Amitabha Chakrabarty', 'Associate Professor', 'CSE', 'amitabha@bracu.ac.bd', 'Computer Vision, Image Processing', 56, 1, 'CV and image processing research.'],
    // BUET
    [null, 16, 'Dr. Mohammad Kaykobad', 'Professor', 'CSE', 'kaykobad@cse.buet.ac.bd', 'Algorithms, Theoretical CS', 165, 0, 'Algorithms researcher and ICPC mentor.'],
    [null, 16, 'Dr. M Sohel Rahman', 'Professor', 'CSE', 'msrahman@cse.buet.ac.bd', 'Bioinformatics, Algorithms', 142, 1, 'Bioinformatics and algorithms expert.'],
    // TUM
    [null, 10, 'Dr. Daniel Cremers', 'Professor', 'Informatics', 'cremers@tum.de', 'Computer Vision, AI', 320, 1, 'Computer vision pioneer at TUM.'],
    // NUS
    [null, 7, 'Dr. Tan Kian Lee', 'Professor', 'School of Computing', 'tankl@nus.edu.sg', 'Databases, Big Data', 198, 1, 'Database systems expert.'],
];
$stmt = $pdo->prepare("INSERT INTO professors (user_id, university_id, name, title, department, email, research_area, publications, accepting_students, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($professors as $p) $stmt->execute($p);

// === LABORATORIES ===
$labs = [
    [1, 'MIT AI Lab', 'Research lab focused on AI ethics, fairness in ML, and explainable AI.', 1, 'NSF, DARPA', 'AI Ethics, Fair ML, Explainability', 3],
    [2, 'Vision Lab', 'Cutting-edge computer vision research.', 1, 'Google Research', 'CV, Deep Learning, Image Generation', 2],
    [3, 'Robotics Group', 'Autonomous systems and HRI research.', 1, 'NASA, DoD', 'Autonomous Robots, HRI', 0],
    [4, 'Stanford NLP Group', 'Leading NLP research worldwide.', 1, 'OpenAI, Anthropic', 'LLMs, Language Understanding', 4],
    [5, 'RL Systems Lab', 'Real-world reinforcement learning applications.', 1, 'NSF', 'RL, Robotics', 2],
    [6, 'Quantum Computing Lab', 'Quantum algorithms and hardware.', 1, 'EPSRC, IBM Quantum', 'Quantum Computing', 1],
    [7, 'UIU Network Security Lab', 'Research on cybersecurity and network security.', 1, 'UGC Bangladesh', 'Network Security, Cryptography', 2],
    [8, 'UIU NLP Lab', 'Bangla NLP and speech recognition research.', 1, 'UGC Bangladesh, ICT Division', 'Bangla NLP, Speech', 2],
    [9, 'AIMS Lab (UIU)', 'AI in healthcare and medical informatics.', 1, 'World Bank, UGC', 'Medical AI, Bioinformatics', 3],
    [10, 'UIU Data Mining Lab', 'Data science and ML research.', 1, 'UGC Bangladesh', 'Data Mining, ML', 2],
    [12, 'BRAC Robotics Lab', 'Robotics and embedded systems.', 1, 'BRAC University Internal', 'Robotics, Embedded Systems', 2],
    [15, 'BUET Bioinformatics Lab', 'Bioinformatics and algorithms.', 1, 'UGC Bangladesh', 'Bioinformatics, Algorithms', 1],
    [16, 'TUM Computer Vision Group', 'World-class CV research.', 1, 'ERC, BMBF Germany', 'Computer Vision, Deep Learning', 4],
];
$stmt = $pdo->prepare("INSERT INTO laboratories (professor_id, name, description, funded, funding_source, research_focus, open_positions) VALUES (?, ?, ?, ?, ?, ?, ?)");
foreach ($labs as $l) $stmt->execute($l);

// === SAMPLE APPLICATIONS (so admin has data to track) ===
$applications = [
    // User 1 (Nafis)
    [1, 1, null, null, 'program', 'submitted', 100, 'Nafis Islam', 'nafis@edupath.com', '+8801712345678', 'BSc CS, UIU', '3.8', '320', null, 'Passionate about ML research...', null, date('Y-m-d H:i:s'), '2026-04-15'],
    [1, 4, null, null, 'program', 'reviewing', 100, 'Nafis Islam', 'nafis@edupath.com', '+8801712345678', 'BSc CS, UIU', '3.8', '320', null, 'AI research at Stanford...', null, date('Y-m-d H:i:s'), '2026-04-30'],
    [1, null, 1, null, 'scholarship', 'submitted', 100, 'Nafis Islam', 'nafis@edupath.com', '+8801712345678', 'BSc CS, UIU', '3.8', null, null, null, null, date('Y-m-d H:i:s'), '2026-02-15'],
    // User 4 (Ayesha)
    [4, 9, null, null, 'program', 'submitted', 100, 'Ayesha Rahman', 'ayesha@example.com', '+8801711111111', 'BSc CS, BRAC University', '3.7', null, null, null, null, date('Y-m-d H:i:s'), '2026-05-31'],
    [4, null, 6, null, 'scholarship', 'reviewing', 100, 'Ayesha Rahman', 'ayesha@example.com', '+8801711111111', 'BSc CS, BRAC University', '3.7', null, null, null, null, date('Y-m-d H:i:s'), '2026-01-15'],
    // User 5 (Rohan)
    [5, 7, null, null, 'program', 'accepted', 100, 'Rohan Hasan', 'rohan@example.com', '+8801722222222', 'BSc CSE, UIU', '3.9', '325', null, null, null, date('Y-m-d H:i:s'), '2026-08-15'],
    [5, null, 16, null, 'scholarship', 'submitted', 100, 'Rohan Hasan', 'rohan@example.com', '+8801722222222', 'BSc CSE, UIU', '3.9', null, null, null, null, date('Y-m-d H:i:s'), '2026-08-15'],
    // User 6 (Fatima)
    [6, 2, null, null, 'program', 'submitted', 100, 'Fatima Khan', 'fatima@example.com', '+8801733333333', 'BSc CS, BUET', '3.85', '318', null, null, null, date('Y-m-d H:i:s'), '2026-05-20'],
    [6, null, 7, null, 'scholarship', 'reviewing', 100, 'Fatima Khan', 'fatima@example.com', '+8801733333333', 'BSc CS, BUET', '3.85', null, null, null, null, date('Y-m-d H:i:s'), '2026-09-30'],
    // User 7 (Tahmid)
    [7, 11, null, null, 'program', 'submitted', 100, 'Tahmid Karim', 'tahmid@example.com', '+8801744444444', 'BSc CS, UIU', '3.6', null, null, null, null, date('Y-m-d H:i:s'), '2026-01-15'],
    [7, null, 3, null, 'scholarship', 'submitted', 100, 'Tahmid Karim', 'tahmid@example.com', '+8801744444444', 'BSc CS, UIU', '3.6', null, null, null, null, date('Y-m-d H:i:s'), '2026-10-31'],
];
$stmt = $pdo->prepare("INSERT INTO applications (user_id, program_id, scholarship_id, professor_id, type, status, progress, full_name, email, phone, current_education, gpa, test_score, work_experience, statement_of_purpose, documents, submitted_at, deadline) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($applications as $a) $stmt->execute($a);

// === NOTIFICATIONS ===
$notifications = [
    [1, 'MIT - Submit References', 'Your reference letters are due in 3 days', 'urgent', 0, '/applications'],
    [1, 'New Scholarship Match', 'Stipendium Hungaricum matches your profile', 'success', 0, '/scholarships'],
    [1, 'Welcome to EduPath!', 'Complete your profile to get personalized recommendations.', 'success', 1, '/profile'],
];
$stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type, is_read, link) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($notifications as $n) $stmt->execute($n);

// === USER PREFERENCES ===
$stmt = $pdo->prepare("INSERT INTO user_preferences (user_id, preferred_country, preferred_field, preferred_degree, budget_range, interests) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([1, 'USA', 'Computer Science', 'Masters', '$50000-$60000', 'Machine Learning, AI Research']);

// === SAVED ITEMS ===
$stmt = $pdo->prepare("INSERT INTO saved_programs (user_id, item_type, item_id) VALUES (?, ?, ?)");
$stmt->execute([1, 'program', 4]);
$stmt->execute([1, 'scholarship', 1]);
$stmt->execute([1, 'professor', 1]);