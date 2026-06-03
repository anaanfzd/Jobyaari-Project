<?php
require_once __DIR__ . '/db.php';

echo "Seeding blog database...\n";

try {
    // Clear existing blogs
    $pdo->exec("DELETE FROM blogs");
    echo "Cleared existing blogs.\n";

    // Sample blog 1: Latest Jobs
    $title1 = "SSC GD Constable Recruitment 2026: Apply Online for 35,680 Vacancies";
    $short1 = "Staff Selection Commission (SSC) has released the official notification for the recruitment of GD Constable in BSF, CISF, CRPF, SSB, ITBP, AR, and SSF. Check details inside.";
    $image1 = "uploads/job_recruitment.png";
    $content1 = '
        <h2>SSC GD Constable Recruitment 2026 Overview</h2>
        <p>The Staff Selection Commission has announced a major recruitment drive for the post of General Duty Constable in various Central Armed Police Forces. Eligible and interested candidates can apply online through the official website.</p>
        
        <h3>Vacancy Distribution</h3>
        <table>
            <thead>
                <tr>
                    <th>Force</th>
                    <th>Male Vacancies</th>
                    <th>Female Vacancies</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>BSF</td>
                    <td>12,000</td>
                    <td>3,000</td>
                    <td>15,000</td>
                </tr>
                <tr>
                    <td>CISF</td>
                    <td>8,500</td>
                    <td>1,500</td>
                    <td>10,000</td>
                </tr>
                <tr>
                    <td>CRPF</td>
                    <td>5,000</td>
                    <td>680</td>
                    <td>5,680</td>
                </tr>
                <tr>
                    <td>Others (SSB, ITBP, SSF)</td>
                    <td>4,200</td>
                    <td>800</td>
                    <td>5,000</td>
                </tr>
            </tbody>
        </table>

        <h3>Eligibility Criteria</h3>
        <ul>
            <li><strong>Education:</strong> Candidates must have passed Matriculation (10th Class) from a recognized board.</li>
            <li><strong>Age Limit:</strong> 18 to 23 years (Age relaxation is applicable as per government rules).</li>
            <li><strong>Nationality:</strong> Candidate must be a citizen of India.</li>
        </ul>

        <h3>How to Apply</h3>
        <ol>
            <li>Go to the official website of Staff Selection Commission.</li>
            <li>Register on the portal using basic details.</li>
            <li>Log in and click on "Apply Online" for GD Constable 2026.</li>
            <li>Upload scanned photograph, signature and fill out educational criteria.</li>
            <li>Pay the application fee of ₹100 online and submit the form.</li>
        </ol>
    ';

    // Sample blog 2: Results
    $title2 = "UPSC Civil Services (Mains) Examination 2025: Merit List & Cut-off Marks Out";
    $short2 = "Union Public Service Commission (UPSC) has officially published the final results and merit list of Civil Services Main Examination 2025. Access top rankers and cut-offs here.";
    $image2 = "uploads/exam_results.png";
    $content2 = '
        <h2>UPSC Civil Services 2025 Result Details</h2>
        <p>The Union Public Service Commission has declared the final results of the prestigious Civil Services Examination 2025. The recommendation list has been compiled based on the written examination and personality test interviews.</p>
        
        <h3>Top 3 All India Rankers</h3>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Roll Number</th>
                    <th>Name of Candidate</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>0843210</td>
                    <td>Aditya Srivastava</td>
                    <td>General</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>1208945</td>
                    <td>Animesh Pradhan</td>
                    <td>OBC</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>0432109</td>
                    <td>Donuru Ananya Reddy</td>
                    <td>General</td>
                </tr>
            </tbody>
        </table>

        <h3>Cut-off Marks Comparison</h3>
        <p>This year saw a competitive threshold. Here are the category-wise cut-off details for the IAS Mains stage:</p>
        <ul>
            <li><strong>General:</strong> 953 Marks</li>
            <li><strong>EWS:</strong> 923 Marks</li>
            <li><strong>OBC:</strong> 919 Marks</li>
            <li><strong>SC / ST:</strong> 890 / 891 Marks</li>
        </ul>

        <h3>Steps to Download Scorecard</h3>
        <ol>
            <li>Visit the UPSC homepage (upsc.gov.in).</li>
            <li>Under the "What\'s New" tab, click on "Civil Services Examination 2025 Final Result".</li>
            <li>Download the PDF and press <strong>Ctrl+F</strong> to search your Roll Number.</li>
            <li>Individual scorecards will be available on the portal shortly.</li>
        </ol>
    ';

    // Sample blog 3: Admit Card
    $title3 = "IBPS PO 2026 Prelims Admit Card Released: Download Exam Hall Ticket Link Here";
    $short3 = "Institute of Banking Personnel Selection (IBPS) has activated the online link to download the Preliminary Examination Call Letter for Probationary Officers (PO) posts.";
    $image3 = "uploads/admit_card.png";
    $content3 = '
        <h2>IBPS PO 2026 Admit Card Out</h2>
        <p>Candidates who registered for the Common Recruitment Process for Probationary Officers (CRP PO/MT-XVI) can now download their call letters from the official IBPS portal. The exams will be conducted across multiple venues next week.</p>
        
        <h3>Exam Schedule & Key Dates</h3>
        <table>
            <thead>
                <tr>
                    <th>Exam Stage</th>
                    <th>Date of Exam</th>
                    <th>Admit Card Download Window</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Preliminary Exam</td>
                    <td>June 12 & June 13, 2026</td>
                    <td>June 03 to June 13, 2026</td>
                </tr>
                <tr>
                    <td>Mains Examination</td>
                    <td>August 2026 (Tentative)</td>
                    <td>To be announced</td>
                </tr>
            </tbody>
        </table>

        <h3>Documents Required at Exam Venue</h3>
        <p>Candidates must carry the following mandatory documents to the examination hall. Failure to produce these will result in disqualification:</p>
        <ul>
            <li><strong>Printed Call Letter:</strong> Clear hard copy of the downloaded Admit Card.</li>
            <li><strong>Original Photo ID:</strong> Aadhaar Card, PAN Card, Driving License, or Passport.</li>
            <li><strong>Photocopy of ID:</strong> A clear photocopy of the same ID carried in original.</li>
            <li><strong>Recent Photographs:</strong> Two passport-size photos matching the application form.</li>
        </ul>

        <blockquote>
            <p><strong>Note:</strong> Ration Card and Learner\'s Driving License will NOT be accepted as valid ID proof.</p>
        </blockquote>
    ';

    // Insert Blog 1
    $stmt = $pdo->prepare("INSERT INTO blogs (title, category, short_description, content, image_path, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    // Set dates slightly apart to test date ordering and filtering
    $stmt->execute([$title1, 'Latest Jobs', $short1, $content1, $image1, date('Y-m-d H:i:s', time() - 3600)]); // 1 hour ago
    $stmt->execute([$title2, 'Results', $short2, $content2, $image2, date('Y-m-d H:i:s', time() - 7200)]); // 2 hours ago
    $stmt->execute([$title3, 'Admit Card', $short3, $content3, $image3, date('Y-m-d H:i:s', time() - 86400)]); // 1 day ago

    echo "Successfully seeded database with 3 sample articles!\n";

} catch (PDOException $e) {
    die("Database seeding failed: " . $e->getMessage());
}
?>
