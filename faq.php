<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frequently Asked Questionst</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            
            padding: 20px;
            line-height: 1.6;
            margin-top: 120px;
        }
        .content{
            padding: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .content {
            text-align: justify;
        }
        .back-button {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #007bff;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .back-button:hover {
            text-decoration: underline;
        }
         /* Footer */
        footer {
    background: #f8f8f8;
    padding: 20px;
    border-radius: 10px;
    margin: 20px;
}

.footer-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    
}

.footer-section {
    
   
}

.footer-section h3 {
    font-size: 18px;
    margin-bottom: 10px;
    font-weight: bold;
}

.footer-section ul {
    list-style: none;
}



.footer-section ul li a {
    text-decoration: none;
    color: #000;
}

.footer-section ul li a:hover {
    text-decoration: underline;
}

.footer-section p {
    margin: 5px 0;
}

.social-icons a {
    font-size: 20px;
    margin-right: 10px;
    color: black;
    text-decoration: none;
}

.social-icons a:hover {
    color: #000;
}


        /* Header */
        .header {
            background-color: 		#f0f8ff;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
            
        }

        .logo {
            font-family: 'EB Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: black;
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 20px;
            align-items: center;
            color: black;
        }

        .nav a {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: black;
            text-decoration: none;
            transition: color 0.3s ease-in-out;
        }

        .nav a:hover {
            color: red;
        }

        .nav button {
            background: rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            border: none;
            padding: 10px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .faq-item {
            margin-bottom: 20px;
        }
        .question {
            font-weight: bold;
            cursor: pointer;
            background-color: grey;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        .answer {
            display: none;
            padding: 10px;
            background-color: #f1f1f1;
            border-radius: 5px;
            margin-top: 5px;
        }
    </style>
    <script>
        function toggleAnswer(id) {
            var answer = document.getElementById(id);
            if (answer.style.display === "none" || answer.style.display === "") {
                answer.style.display = "block";
            } else {
                answer.style.display = "none";
            }
        }
    </script>
</head>
<body>
    
     <header class="header">
        <div class="logo">SAYHET</div>
        <div class="hamburger" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>
        <nav class="nav">
            
            
             <a href="index.html" class="back-button" style=" color:black;">&#8592; Back to Home</a> 
        </nav>
    </header>
    
    
    
    <div class="content">
         
        <h1>Frequently Asked Questions (FAQ)</h1>

        <!-- FAQ Items -->
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q1')">1. What is Sayhet's Electronic Medical Record (EMR) System?</div><div class="answer" id="q1">Sayhet's EMR system is a digital version of a patient's paper chart, designed to streamline and
enhance patient care. It allows healthcare providers to securely store, manage, and access patient
information, including medical history, treatment plans, test results, and medications, all in one
place</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q2')">2. How does the Hospital Management System (HMS) work?</div><div class="answer" id="q2">Sayhet's Hospital Management System (HMS) integrates all aspects of hospital administration,
including patient registration, appointment scheduling, billing, inventory management, and staff
management. It helps hospitals streamline operations, improve patient care, and ensure smooth dayto-day functioning</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q3')">3. Is Sayhet's system cloud-based?</div><div class="answer" id="q3">Yes, Sayhet's EMR and Hospital Management System are cloud-based, offering healthcare providers
easy access to patient data and hospital management features from anywhere with an internet
connection. This also ensures data security and scalability.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q4')">4. How secure is patient data in Sayhet's system?</div><div class="answer" id="q4">Sayhet follows industry-standard security protocols to ensure that patient data is encrypted and
stored securely. Our system complies with healthcare regulations, such as HIPAA, ensuring the
protection of sensitive health information.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q5')">5. Can Sayhet's system be customized to suit the specific needs of my hospital?</div><div class="answer" id="q5">Yes, Sayhet's system is highly customizable. We offer a range of features that can be tailored to fit
your hospital's unique requirements, whether you need specialty modules or specific reporting
features. Our team works with you to ensure the system is tailored to your workflows.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q6')">6. Does Sayhet’s system support multiple departments?</div><div class="answer" id="q6">Absolutely! Sayhet’s EMR and HMS are designed to support multiple departments such as
outpatient, inpatient, emergency, pharmacy, radiology, and laboratory services. This ensures that
your hospital can have a fully integrated management system for efficient patient care.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q7')">7. Can I access the system remotely?</div><div class="answer" id="q7">Yes, as a cloud-based system, Sayhet’s EMR and HMS can be accessed remotely. Healthcare
providers, administrators, and authorized personnel can log into the system from anywhere, using
their secure credentials.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q8')">8. What kind of support does Sayhet offer?</div><div class="answer" id="q8">Sayhet provides 24/7 customer support through phone, email, and live chat. Our support team is
ready to assist with system setup, troubleshooting, and training to ensure smooth operation.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q9')">9. How easy is it to train staff to use Sayhet's system?</div><div class="answer" id="q9">Sayhet’s user interface is designed to be intuitive and user-friendly. We provide comprehensive
training programs for hospital staff, including online tutorials, user manuals, and hands-on training
sessions to ensure they can quickly learn how to use the system effectively.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q10')">10. Does Sayhet's system integrate with other software?</div><div class="answer" id="q10">Yes, Sayhet’s system is designed to integrate seamlessly with other healthcare software, including
laboratory management systems, pharmacy systems, and billing software. This ensures that data
flows smoothly across different departments without requiring manual input.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q11')">11. How much does Sayhet's system cost?</div><div class="answer" id="q11">Pricing for Sayhet’s system varies depending on the size of your hospital, the number of users, and
the specific features you require. We offer flexible pricing plans tailored to your needs. Please
contact our sales team for a personalized quote.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q12')">12. Can Sayhet's system handle large volumes of data?</div><div class="answer" id="q12">Yes, Sayhet’s cloud-based system is scalable and can handle large volumes of data. Whether you have
a small clinic or a large hospital, the system can scale to accommodate your data storage and
processing needs.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q13')">13. Can patients access their medical records?</div><div class="answer" id="q13">Yes, Sayhet offers a patient portal that allows patients to view their own medical records, schedule
appointments, request prescriptions, and communicate with healthcare providers, all from the
comfort of their homes.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q14')">14. How long does it take to implement Sayhet's system?</div><div class="answer" id="q14">The implementation time depends on the size of your hospital and the complexity of your existing
systems. Typically, our implementation process can take anywhere from a few weeks to a couple of
months, including training and data migration.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q15')">15. Can Sayhet help with data migration?</div><div class="answer" id="q15">Yes, Sayhet offers data migration services to help transition from your current EMR or hospital
management system. Our team will work closely with you to ensure a smooth transfer of all relevant
patient and hospital data into the Sayhet system.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q16')">16. Is Sayhet's system compliant with healthcare regulations?</div><div class="answer" id="q16">Yes, Sayhet’s system is fully compliant with healthcare regulations such as HIPAA, ensuring that all
patient data is stored and transmitted securely, and that your hospital meets legal requirements for
data protection and privacy.
</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q17')">17. Can Sayhet generate hospital performance reports?</div><div class="answer" id="q17">Yes, Sayhet's system includes robust reporting and analytics tools that allow you to track hospital
performance, monitor key metrics, generate financial reports, and analyze patient care outcomes.
This data can help in decision-making and improving overall hospital efficiency</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q18')">18. Who can use Sayhet's system?</div><div class="answer" id="q18">Sayhet’s system is designed for use by various healthcare professionals, including doctors, nurses,
pharmacists, laboratory technicians, radiologists, and hospital administrators. Each user role has
customized access and functionality based on their responsibilities.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q19')">19. How do I get started?</div><div class="answer" id="q19">To get started, simply reach out to our sales or support team through the contact form on our
website. We’ll walk you through the process of selecting the right features for your hospital, provide
a demo, and assist with installation and training.</div></div>
        <div class="faq-item"><div class="question" onclick="toggleAnswer('q20')">20. Does Sayhet support mobile access?</div><div class="answer" id="q20">Yes, Sayhet’s system supports mobile access through dedicated apps for iOS and Android, allowing
healthcare professionals to access patient information, update records, and manage hospital tasks on
the go.</div></div>
    </div>
   
    
  
</body>
</html>