<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

echo "<style>body{font-family:Arial,sans-serif;max-width:700px;margin:40px auto;padding:20px;background:#0b1120;color:#fff;} .success{background:#10b981;padding:12px 20px;border-radius:8px;margin:10px 0;} .error{background:#ef4444;padding:12px 20px;border-radius:8px;margin:10px 0;} h2{color:#3b82f6;}</style>";
echo "<h2>🌱 Blog Portal - Database Seeder</h2>";

try {
    $pdo->exec("DELETE FROM blogs");
    echo "<div class='success'>✅ Cleared existing blogs.</div>";

    $blogs = [
        [
            'title' => 'Railway RRB NTPC 2026: Apply for 11,558 Vacancies – Last Date June 30',
            'category' => 'Latest Jobs',
            'short_description' => 'Indian Railways has announced a massive recruitment for Non-Technical Popular Category (NTPC) posts. Graduate and undergraduate candidates can apply online.',
            'image_path' => 'uploads/job_recruitment.png',
            'content' => '<h2>RRB NTPC 2026 – Full Notification</h2><p>The Railway Recruitment Board (RRB) has released the official notification for the NTPC recruitment 2026. This is one of the most awaited government job opportunities for lakhs of aspirants across India.</p><h3>Vacancy Details</h3><table><thead><tr><th>Post Name</th><th>Graduate Level</th><th>Undergraduate Level</th><th>Total</th></tr></thead><tbody><tr><td>Junior Clerk cum Typist</td><td>–</td><td>1,736</td><td>1,736</td></tr><tr><td>Junior Time Keeper</td><td>–</td><td>1,508</td><td>1,508</td></tr><tr><td>Commercial cum Ticket Clerk</td><td>–</td><td>5,714</td><td>5,714</td></tr><tr><td>Traffic Assistant</td><td>1,100</td><td>–</td><td>1,100</td></tr><tr><td>Station Master</td><td>994</td><td>–</td><td>994</td></tr></tbody></table><h3>Eligibility Criteria</h3><ul><li><strong>Age Limit:</strong> 18–30 years (relaxation applicable for reserved categories)</li><li><strong>Education:</strong> 12th Pass for UG level | Graduate for Graduate level posts</li><li><strong>Nationality:</strong> Indian citizens only</li></ul><h3>Important Dates</h3><ul><li><strong>Start Date:</strong> June 1, 2026</li><li><strong>Last Date to Apply:</strong> June 30, 2026</li><li><strong>CBT Exam Date:</strong> September 2026 (Tentative)</li></ul><h3>How to Apply</h3><ol><li>Visit the official RRB website for your region</li><li>Click on "CEN NTPC 2026" notification</li><li>Register using your Email ID and Mobile Number</li><li>Fill in the online application form carefully</li><li>Upload scanned photo and signature</li><li>Pay application fee: Rs.500 (General) | Rs.250 (SC/ST/Women)</li><li>Submit and save the confirmation number</li></ol><blockquote><strong>Note:</strong> Candidates should apply only on the official RRB regional websites. Beware of fraudulent websites.</blockquote>'
        ],
        [
            'title' => 'UPSC NDA 2026 Recruitment: 400 Vacancies for Army, Navy and Air Force',
            'category' => 'Latest Jobs',
            'short_description' => 'UPSC has released the NDA & NA Examination (I) 2026 notification. Unmarried male and female candidates who have passed Class 12 can apply.',
            'image_path' => 'uploads/job_recruitment.png',
            'content' => '<h2>UPSC NDA &amp; NA Examination (I) 2026</h2><p>The Union Public Service Commission (UPSC) has officially notified the National Defence Academy and Naval Academy Examination (I) for the year 2026. This is a golden opportunity for young candidates aspiring to join the Indian Armed Forces.</p><h3>Vacancy Breakdown</h3><table><thead><tr><th>Wing</th><th>Vacancies</th></tr></thead><tbody><tr><td>Army</td><td>208</td></tr><tr><td>Navy</td><td>42</td></tr><tr><td>Air Force (Flying)</td><td>92</td></tr><tr><td>Naval Academy (10+2 Cadet Entry)</td><td>30</td></tr><tr><td>Air Force (Ground Duties)</td><td>28</td></tr></tbody></table><h3>Eligibility</h3><ul><li><strong>Age:</strong> Born between July 2, 2007 and July 1, 2010</li><li><strong>Education:</strong> Class 12 passed or appearing (Physics &amp; Math required for Air Force/Navy)</li><li><strong>Gender:</strong> Open to both male and female candidates</li><li><strong>Marital Status:</strong> Must be unmarried</li></ul><h3>Selection Process</h3><ol><li>Written Examination (Mathematics + General Ability Test)</li><li>SSB Interview</li><li>Medical Examination</li></ol>'
        ],
        [
            'title' => 'UPSC Civil Services (Mains) 2025 Final Result Declared – Merit List Released',
            'category' => 'Results',
            'short_description' => 'UPSC has officially declared the final results of the Civil Services (Mains) Examination 2025. Check your roll number in the merit list and download your scorecard.',
            'image_path' => 'uploads/exam_results.png',
            'content' => '<h2>UPSC Civil Services 2025 – Final Result Out</h2><p>The Union Public Service Commission (UPSC) has announced the final results of the prestigious Civil Services Examination 2025. Candidates who appeared in the written exam and personality test can now check their names in the recommendation list.</p><h3>Top 5 All India Rankers</h3><table><thead><tr><th>AIR Rank</th><th>Name</th><th>Category</th><th>Service Allocated</th></tr></thead><tbody><tr><td>1</td><td>Aditya Srivastava</td><td>General</td><td>IAS</td></tr><tr><td>2</td><td>Animesh Pradhan</td><td>OBC</td><td>IAS</td></tr><tr><td>3</td><td>Donuru Ananya Reddy</td><td>General</td><td>IAS</td></tr><tr><td>4</td><td>Ruhani</td><td>General</td><td>IAS</td></tr><tr><td>5</td><td>Naman Goyal</td><td>General</td><td>IPS</td></tr></tbody></table><h3>Category-wise Cut-off Marks</h3><ul><li><strong>General:</strong> 953 marks</li><li><strong>EWS:</strong> 923 marks</li><li><strong>OBC:</strong> 919 marks</li><li><strong>SC:</strong> 890 marks</li><li><strong>ST:</strong> 891 marks</li></ul><h3>How to Check Your Result</h3><ol><li>Visit upsc.gov.in</li><li>Click on "Civil Services 2025 Final Result" under What\'s New</li><li>Download the PDF merit list</li><li>Press Ctrl+F and search your Roll Number</li></ol>'
        ],
        [
            'title' => 'SSC CGL Tier 2 Result 2025 Declared – Download Scorecard & Cut-off Marks',
            'category' => 'Results',
            'short_description' => 'Staff Selection Commission has announced the SSC CGL Tier 2 result 2025. Qualified candidates will now be called for Document Verification and Skill Test.',
            'image_path' => 'uploads/exam_results.png',
            'content' => '<h2>SSC CGL Tier 2 Result 2025</h2><p>The Staff Selection Commission (SSC) has officially declared the Combined Graduate Level (CGL) Tier 2 Examination Result 2025. Candidates who appeared in the Tier 2 exam can now check their status on the official website.</p><h3>Cut-off Marks (Tier 1 + Tier 2 Combined)</h3><table><thead><tr><th>Category</th><th>Cut-off</th><th>Status</th></tr></thead><tbody><tr><td>General (UR)</td><td>414.50</td><td>Qualified</td></tr><tr><td>OBC</td><td>403.75</td><td>Qualified</td></tr><tr><td>EWS</td><td>400.25</td><td>Qualified</td></tr><tr><td>SC</td><td>382.50</td><td>Qualified</td></tr><tr><td>ST</td><td>371.00</td><td>Qualified</td></tr></tbody></table><h3>Next Steps After Qualifying</h3><ul><li>Document Verification (DV) for all posts</li><li>Computer Proficiency Test (CPT)</li><li>Skill Test (DEST) for Tax Assistant posts</li></ul><h3>How to Download Scorecard</h3><ol><li>Visit ssc.gov.in</li><li>Click on "Result" section</li><li>Find "CGL Tier 2 Result 2025"</li><li>Log in with Roll Number and DOB</li><li>Download and print the scorecard</li></ol>'
        ],
        [
            'title' => 'IBPS PO 2026 Admit Card Out – Download Prelims Call Letter Now',
            'category' => 'Admit Card',
            'short_description' => 'IBPS has released the PO Prelims 2026 Admit Card. Candidates can now download their hall ticket from the official IBPS portal before the exam date.',
            'image_path' => 'uploads/admit_card.png',
            'content' => '<h2>IBPS PO 2026 Prelims Admit Card Released</h2><p>The Institute of Banking Personnel Selection (IBPS) has activated the Admit Card download link for the Probationary Officers (PO) Preliminary Examination 2026. All registered candidates can download their call letters from the official portal.</p><h3>Exam Schedule</h3><table><thead><tr><th>Exam Stage</th><th>Exam Date</th><th>Download Period</th></tr></thead><tbody><tr><td>PO Prelims</td><td>June 12 &amp; 13, 2026</td><td>June 3 – June 13, 2026</td></tr><tr><td>PO Mains</td><td>August 2026</td><td>To be announced</td></tr></tbody></table><h3>Documents to Carry at Exam Venue</h3><ul><li><strong>Printed Admit Card</strong> – Clear hard copy mandatory</li><li><strong>Original Photo ID</strong> – Aadhaar / PAN / Passport / Driving License</li><li><strong>Photocopy of ID</strong> – Self-attested copy of same ID</li><li><strong>Two Passport Photos</strong> – Same as uploaded during registration</li></ul><h3>Steps to Download Admit Card</h3><ol><li>Visit ibps.in</li><li>Click on "CRP PO/MT-XVI Preliminary Exam Call Letter"</li><li>Enter your Registration Number and Date of Birth</li><li>Click Submit and download the PDF</li><li>Print on A4 paper</li></ol><blockquote><strong>Important:</strong> Candidates arriving without a valid Admit Card and Photo ID will NOT be allowed inside the examination hall.</blockquote>'
        ],
        [
            'title' => 'SSC CHSL 2026 Tier 1 Admit Card Released for All Regions – Download Link',
            'category' => 'Admit Card',
            'short_description' => 'SSC has released the CHSL Tier 1 Admit Card 2026 region-wise. Candidates from all 26 regional boards can now download their hall tickets.',
            'image_path' => 'uploads/admit_card.png',
            'content' => '<h2>SSC CHSL 2026 Tier 1 Admit Card – All Regions</h2><p>Staff Selection Commission has officially released the Admit Card for the Combined Higher Secondary Level (CHSL) Tier 1 examination 2026 for all regions. The exam will be conducted in online/CBT mode across multiple cities.</p><h3>Region-wise Status</h3><table><thead><tr><th>SSC Region</th><th>States Covered</th><th>Status</th></tr></thead><tbody><tr><td>SSC NR (Northern Region)</td><td>Delhi, Rajasthan, Uttarakhand</td><td>Available</td></tr><tr><td>SSC ER (Eastern Region)</td><td>West Bengal, Bihar, Jharkhand</td><td>Available</td></tr><tr><td>SSC SR (Southern Region)</td><td>Tamil Nadu, Kerala, Karnataka</td><td>Available</td></tr><tr><td>SSC MPR (Madhya Pradesh)</td><td>MP, Chhattisgarh</td><td>Available</td></tr><tr><td>SSC WR (Western Region)</td><td>Maharashtra, Gujarat</td><td>Available</td></tr></tbody></table><h3>Exam Pattern – Tier 1</h3><ul><li><strong>Mode:</strong> Computer Based Test (CBT)</li><li><strong>Duration:</strong> 60 Minutes</li><li><strong>Questions:</strong> 100 MCQs</li><li><strong>Marking:</strong> +2 for correct | -0.50 for wrong</li><li><strong>Sections:</strong> English, General Intelligence, Quantitative Aptitude, General Awareness</li></ul><h3>How to Download</h3><ol><li>Visit ssc.gov.in</li><li>Go to your regional SSC website</li><li>Find "CHSL Tier 1 2026 Admit Card"</li><li>Login with Registration ID and Password</li><li>Download and print the hall ticket</li></ol>'
        ],
        [
            'title' => 'SSC MTS Recruitment 2026: Apply Online for 8,326 Vacancies',
            'category' => 'Latest Jobs',
            'short_description' => 'Staff Selection Commission (SSC) has released the notification for Multi-Tasking Staff (MTS) and Havaldar recruitment 2026. Apply online before July 15.',
            'image_path' => 'uploads/job_recruitment.png',
            'content' => '<h2>SSC MTS 2026 – Official Notification Out</h2><p>The Staff Selection Commission has released the official recruitment notification for Multi-Tasking (Non-Technical) Staff and Havaldar (CBIC &amp; CBN) Examination 2026. This is a massive opportunity for 10th pass candidates looking for a secure government job.</p><h3>Vacancy Details</h3><table><thead><tr><th>Post Name</th><th>Department</th><th>Total Vacancies</th></tr></thead><tbody><tr><td>MTS (Multi-Tasking Staff)</td><td>Various Ministries/Depts</td><td>4,867</td></tr><tr><td>Havaldar</td><td>CBIC &amp; CBN</td><td>3,459</td></tr></tbody></table><h3>Eligibility Criteria</h3><ul><li><strong>Education:</strong> Matriculation (Class 10th pass) from a recognized Board.</li><li><strong>Age Limit:</strong> 18 to 25 years (MTS) and 18 to 27 years (Havaldar and some MTS posts). Age relaxation applies as per government rules.</li></ul><h3>Selection Process</h3><ol><li>Computer Based Examination (CBE) – Numerical/Mathematical, Reasoning, General Awareness, and English Language.</li><li>Physical Efficiency Test (PET) / Physical Standard Test (PST) – Only for Havaldar posts.</li></ol>'
        ],
        [
            'title' => 'IBPS Clerk 2026 Prelims Result Declared – Check Scorecard & Cut-off Marks',
            'category' => 'Results',
            'short_description' => 'The Institute of Banking Personnel Selection has declared the Prelims results for IBPS Clerk 2026. Candidates can check their qualifying status for the Mains Exam.',
            'image_path' => 'uploads/exam_results.png',
            'content' => '<h2>IBPS Clerk 2026 – Preliminary Exam Result Out</h2><p>The Institute of Banking Personnel Selection (IBPS) has declared the result of the Online Preliminary Examination for recruitment of Clerical Cadre (CRP Clerks-XVI). Candidates can check their result status by logging into the official portal.</p><h3>Exam Summary</h3><table><thead><tr><th>Event</th><th>Details</th></tr></thead><tbody><tr><td>Exam Mode</td><td>Computer Based Test (CBT)</td></tr><tr><td>Result Status</td><td>Declared (Available until June 25)</td></tr><tr><td>Mains Exam Date</td><td>July 19, 2026 (Expected)</td></tr></tbody></table><h3>Section-wise Expected Cut-off</h3><ul><li><strong>English Language:</strong> 12.50 marks</li><li><strong>Numerical Ability:</strong> 16.25 marks</li><li><strong>Reasoning Ability:</strong> 15.00 marks</li></ul><h3>How to Check Your Result</h3><ol><li>Go to the official website: ibps.in</li><li>Click on the link "Result Status of Online Preliminary Exam for CRP Clerks-XVI"</li><li>Enter your Registration Number/Roll Number and Password/DOB</li><li>Enter the Captcha code and click Login</li><li>Your result status (Qualified/Not Qualified) will be displayed</li></ol>'
        ],
        [
            'title' => 'UPSC Civil Services Prelims Admit Card 2026 Released – Download Hall Ticket Now',
            'category' => 'Admit Card',
            'short_description' => 'The Union Public Service Commission (UPSC) has released the admit cards for Civil Services (Prelims) Exam 2026. Download link and guidelines here.',
            'image_path' => 'uploads/admit_card.png',
            'content' => '<h2>UPSC Civil Services Prelims 2026 Admit Card Available</h2><p>The Union Public Service Commission (UPSC) has released the e-Admit Card for the Civil Services (Preliminary) Examination 2026. Candidates who have registered can download their call letter from the official portal upsc.gov.in.</p><h3>Important Dates &amp; Details</h3><table><thead><tr><th>Activity</th><th>Dates</th></tr></thead><tbody><tr><td>Admit Card Release</td><td>June 8, 2026</td></tr><tr><td>Prelims Exam Date</td><td>June 21, 2026</td></tr><tr><td>Paper 1 (GS) Timing</td><td>09:30 AM to 11:30 AM</td></tr><tr><td>Paper 2 (CSAT) Timing</td><td>02:30 PM to 04:30 PM</td></tr></tbody></table><h3>Important Exam Day Guidelines</h3><ul><li><strong>Carry a Printed Copy:</strong> Only physical, printed copies of the e-Admit Card are allowed at the exam center.</li><li><strong>Valid Photo ID Card:</strong> You must carry the original photo identity card mentioned in your application form.</li><li><strong>Black Ball Point Pen:</strong> Candidates must use a black ballpoint pen to fill the OMR sheets.</li></ul><h3>Steps to Download</h3><ol><li>Visit upsc.gov.in</li><li>Under "What\'s New", click on "e-Admit Card: Civil Services (Preliminary) Examination, 2026"</li><li>Click on the download link and read instructions carefully</li><li>Choose to log in using either Registration ID or Roll Number</li><li>Enter credentials, download the PDF, and print it immediately</li></ol>'
        ],
    ];

    $stmt = $pdo->prepare("INSERT INTO blogs (title, category, short_description, content, image_path, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $timestamps = [
        date('Y-m-d H:i:s', time() - 3600),
        date('Y-m-d H:i:s', time() - 7200),
        date('Y-m-d H:i:s', time() - 10800),
        date('Y-m-d H:i:s', time() - 86400),
        date('Y-m-d H:i:s', time() - 172800),
        date('Y-m-d H:i:s', time() - 259200),
        date('Y-m-d H:i:s', time() - 345600),
        date('Y-m-d H:i:s', time() - 432000),
        date('Y-m-d H:i:s', time() - 518400),
    ];

    foreach ($blogs as $i => $blog) {
        $stmt->execute([$blog['title'], $blog['category'], $blog['short_description'], $blog['content'], $blog['image_path'], $timestamps[$i]]);
        echo "<div class='success'>✅ Inserted: <strong>" . htmlspecialchars($blog['title']) . "</strong> [" . $blog['category'] . "]</div>";
    }

    echo "<h2 style='color:#10b981;margin-top:30px;'>🎉 All 9 sample blogs seeded successfully!</h2>";;
    echo "<p><a href='/' style='background:#3b82f6;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;display:inline-block;margin-top:10px;'>→ Go to Blog Home</a></p>";

} catch (PDOException $e) {
    echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
}
?>
