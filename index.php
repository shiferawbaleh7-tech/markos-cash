
<?php
session_start();

// ---------- DATABASE CONNECTION ----------
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'markos_cash_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ---------- LANGUAGE HANDLING ----------
$available_langs = ['en', 'am', 'ti', 'om', 'zh', 'ar'];
$lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'en';
if (!in_array($lang, $available_langs)) $lang = 'en';
$_SESSION['lang'] = $lang;

// ---------- HANDLE FORM SUBMISSION ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $fullname = $conn->real_escape_string($_POST['fullname'] ?? '');
    $phone    = $conn->real_escape_string($_POST['phone'] ?? '');
    $email    = $conn->real_escape_string($_POST['email'] ?? '');
    $message  = $conn->real_escape_string($_POST['message'] ?? '');

    if ($fullname && $phone && $email) {
        $sql = "INSERT INTO registrations (fullname, phone, email, message) VALUES ('$fullname', '$phone', '$email', '$message')";
        if ($conn->query($sql)) {
            $success = true;
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

// ---------- COMPLETE TRANSLATIONS FOR ALL 6 LANGUAGES ----------
$translations = [
    'en' => [
        'site_title' => 'Markos Cash | E‑commerce Solutions',
        'logo' => 'Markos <span>Cash</span>',
        'nav_home' => 'Home',
        'nav_about' => 'About',
        'nav_services' => 'Services',
        'nav_contact' => 'Contact',
        'hero_title' => 'Your Trusted Partner in E‑commerce Finance',
        'hero_desc' => 'Fast, flexible, and reliable funding solutions for online businesses.',
        'hero_btn' => 'Get Started',
        'about_title' => 'About Markos Cash',
        'about_text' => 'Markos Cash is a premier financial service provider dedicated to empowering e‑commerce entrepreneurs in Debremarkos and beyond. With years of experience in the digital economy, we offer tailored lending solutions to help online businesses grow, manage cash flow, and seize new opportunities. Our mission is to provide fast, transparent, and accessible funding so you can focus on what you do best – building your e‑commerce success.',
        'services_title' => 'Our E‑commerce Services',
        'inventory_title' => 'Inventory Financing',
        'inventory_desc' => 'Get funds to stock up on high‑demand products without tying up your working capital.',
        'working_title' => 'Working Capital Loans',
        'working_desc' => 'Bridge seasonal gaps or expand your marketing campaigns with flexible repayment terms.',
        'marketplace_title' => 'Marketplace Seller Funding',
        'marketplace_desc' => 'Loans based on your sales history on platforms like Amazon, Jumia, or Shopify.',
        'invoice_title' => 'Invoice Factoring',
        'invoice_desc' => 'Turn unpaid invoices into immediate cash to keep your operations running smoothly.',
        'mobile_title' => 'Mobile Money Integration',
        'mobile_desc' => 'Seamless payment solutions and cash advances through Telebirr, CBE Birr, and others.',
        'consultancy_title' => 'E‑commerce Consultancy',
        'consultancy_desc' => 'Expert advice on scaling your online store, digital marketing, and financial planning.',
        'pricing_title' => 'Product Price List',
        'show_pricing_btn' => '📋 Show Price List',
        'hide_pricing_btn' => '🔒 Hide Price List',
        'local_price' => 'Ethiopia (ETB) – 20% OFF',
        'intl_price' => 'International (USD/EUR)',
        'product_name' => 'Product',
        'price_local' => 'Price (ETB)',
        'price_intl' => 'Price (USD)',
        'product_names' => [
            'Premium Smartphone',
            'Wireless Headphones',
            'Laptop Bag',
            'Smart Watch',
            'Power Bank 20000mAh',
            'Bluetooth Speaker'
        ],
        'product_prices_local' => [
            '12,000 (was 15,000)',
            '2,400 (was 3,000)',
            '800 (was 1,000)',
            '3,200 (was 4,000)',
            '1,600 (was 2,000)',
            '2,000 (was 2,500)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* 20% discount applied for Ethiopian buyers.',
        'contact_title' => 'Request a Callback',
        'form_name' => 'Full Name *',
        'form_phone' => 'Phone Number *',
        'form_email' => 'Email *',
        'form_message' => 'Message (optional)',
        'form_submit' => 'Send Request',
        'success_msg' => '✅ Registration successful! We\'ll contact you soon.',
        'error_msg' => 'Please fill in all required fields.',
        'footer_text' => '© 2026 Markos Cash. All rights reserved.',
        'footer_location' => 'Serving Debremarkos and all of Ethiopia.',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => 'Request a Quote →',
        // Modal details
        'modal_inventory_title' => 'Inventory Financing',
        'modal_inventory_desc' => 'We offer bulk purchase discounts for large orders, helping you take advantage of seasonal trends and supplier deals. Repay as you sell.',
        'modal_inventory_price' => '💰 ETB 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['No collateral for small businesses', 'Flexible repayment based on sales', 'Quick approval – funds within 24 hours'],
        'modal_working_title' => 'Working Capital Loans',
        'modal_working_desc' => 'Keep your e‑commerce operations running smoothly with our fast working capital solutions.',
        'modal_working_price' => '💰 ETB 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['Loans from 5,000 ETB', 'Repayment 3‑18 months', 'No hidden fees'],
        'modal_marketplace_title' => 'Marketplace Seller Funding',
        'modal_marketplace_desc' => 'Funding based on your sales history on Amazon, Jumia, Shopify, etc.',
        'modal_marketplace_price' => '💰 Up to 80% of monthly sales',
        'modal_marketplace_features' => ['Up to 80% of sales', 'Direct deposit', 'Simple application'],
        'modal_invoice_title' => 'Invoice Factoring',
        'modal_invoice_desc' => 'Unlock cash trapped in unpaid invoices. We advance up to 90% of invoice value.',
        'modal_invoice_price' => '💰 90% of invoice | Up to $50,000',
        'modal_invoice_features' => ['No waiting 30‑90 days', 'We handle collection (optional)', 'Improve cash flow instantly'],
        'modal_mobile_title' => 'Mobile Money Integration',
        'modal_mobile_desc' => 'Integrate with Telebirr, CBE Birr, and other mobile money platforms.',
        'modal_mobile_price' => '💰 Free integration | Advances up to 50,000 ETB',
        'modal_mobile_features' => ['Seamless API', 'Cash advances up to 50,000 ETB', 'Fully digital'],
        'modal_consultancy_title' => 'E‑commerce Consultancy',
        'modal_consultancy_desc' => 'Expert advice on scaling your online store, digital marketing, and financial planning.',
        'modal_consultancy_price' => '💰 From 2,000 ETB/hour | From $40/hour',
        'modal_consultancy_features' => ['Free initial consultation', 'Custom growth plans', 'Ongoing support']
    ],
    'am' => [
        'site_title' => 'ማርቆስ ካሽ | የኢ-ኮሜርስ መፍትሄዎች',
        'logo' => 'ማርቆስ <span>ካሽ</span>',
        'nav_home' => 'መነሻ',
        'nav_about' => 'ስለ እኛ',
        'nav_services' => 'አገልግሎቶች',
        'nav_contact' => 'አግኙን',
        'hero_title' => 'በኢ-ኮሜርስ ፋይናንስ የታመነ አጋርዎ',
        'hero_desc' => 'ፈጣን፣ ተለዋዋጭ እና አስተማማኝ የገንዘብ መፍትሄዎች ለኦንላይን ንግዶች።',
        'hero_btn' => 'ጀምር',
        'about_title' => 'ስለ ማርቆስ ካሽ',
        'about_text' => 'ማርቆስ ካሽ በደብረ ማርቆስ እና ከዚያም በላይ የኢ-ኮሜርስ ሥራ ፈጣሪዎችን ለማበረታታት የሚተጋ ዋና የፋይናንስ አገልግሎት አቅራቢ ነው። በዲጂታል ኢኮኖሚ ውስጥ ለዓመታት ባገኘነው ልምድ፣ የኦንላይን ንግዶች እንዲያድጉ፣ የገንዘብ ፍሰትን እንዲያስተዳድሩ እና አዳዲስ እድሎችን እንዲይዙ የተዘጋጁ የብድር መፍትሄዎችን እናቀርባለን።',
        'services_title' => 'የኢ-ኮሜርስ አገልግሎቶቻችን',
        'inventory_title' => 'የእቃ ዝርዝር ፋይናንስ',
        'inventory_desc' => 'ከፍተኛ ፍላጎት ያላቸውን ምርቶች ለመግዛት የሚያስችል ገንዘብ ያግኙ።',
        'working_title' => 'የሥራ ካፒታል ብድር',
        'working_desc' => 'ወቅታዊ ክፍተቶችን ለመሙላት ወይም የግብይት ዘመቻዎችን ለማስፋት ተለዋዋጭ የክፍያ ውሎች።',
        'marketplace_title' => 'የገበያ ቦታ ሻጭ ፈንድ',
        'marketplace_desc' => 'እንደ አማዞን፣ ጁሚያ፣ ሾፒፋይ ባሉ መድረኮች ላይ በሽያጭ ታሪክዎ ላይ የተመሠረተ ብድር።',
        'invoice_title' => 'የደረሰኝ ማቀናበሪያ',
        'invoice_desc' => 'ያልተከፈሉ ደረሰኞችን ወዲያውኑ ገንዘብ ያድርጉ።',
        'mobile_title' => 'የሞባይል ገንዘብ ውህደት',
        'mobile_desc' => 'በቴሌብር፣ ሲቢኢ ብር እና ሌሎች የሞባይል ገንዘብ መድረኮች አማካኝነት ክፍያ መፍትሄዎች።',
        'consultancy_title' => 'የኢ-ኮሜርስ አማካሪ',
        'consultancy_desc' => 'የኦንላይን መደብርዎን ለማሳደግ፣ ዲጂታል ግብይት እና የፋይናንስ እቅድ ላይ የባለሙያ ምክር።',
        'pricing_title' => 'የምርቶች ዋጋ ዝርዝር',
        'show_pricing_btn' => '📋 የዋጋ ዝርዝር ይመልከቱ',
        'hide_pricing_btn' => '🔒 ዝርዝሩን ደብቅ',
        'local_price' => 'ኢትዮጵያ (ብር) – 20% ቅናሽ',
        'intl_price' => 'አለም አቀፍ (ዶላር/ዩሮ)',
        'product_name' => 'ምርት',
        'price_local' => 'ዋጋ (ብር)',
        'price_intl' => 'ዋጋ (ዶላር)',
        'product_names' => [
            'ፕሪሚየም ስማርትፎን',
            'ገመድ አልባ የጆሮ ማዳመጫ',
            'ላፕቶፕ ቦርሳ',
            'ስማርት ሰዓት',
            'ፓወር ባንክ 20000mAh',
            'ብሉቱዝ ስፒከር'
        ],
        'product_prices_local' => [
            '12,000 (ከ15,000 ቅናሽ)',
            '2,400 (ከ3,000 ቅናሽ)',
            '800 (ከ1,000 ቅናሽ)',
            '3,200 (ከ4,000 ቅናሽ)',
            '1,600 (ከ2,000 ቅናሽ)',
            '2,000 (ከ2,500 ቅናሽ)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* ለኢትዮጵያ ገዢዎች 20% ቅናሽ ተግባራዊ ሆኗል።',
        'contact_title' => 'ጥሪ ይጠይቁ',
        'form_name' => 'ሙሉ ስም *',
        'form_phone' => 'ስልክ ቁጥር *',
        'form_email' => 'ኢሜይል *',
        'form_message' => 'መልእክት (አማራጭ)',
        'form_submit' => 'ላክ',
        'success_msg' => '✅ ምዝገባ ተሳክቷል! በቅርቡ እናገኛለን።',
        'error_msg' => 'እባክዎ ሁሉንም አስፈላጊ መረጃዎች ይሙሉ።',
        'footer_text' => '© 2026 ማርቆስ ካሽ። ሁሉም መብቶች የተጠበቁ ናቸው።',
        'footer_location' => 'ደብረ ማርቆስ እና በመላ ኢትዮጵያ እናገለግላለን።',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => 'ጥቅስ ይጠይቁ →',
        // Amharic modal details
        'modal_inventory_title' => 'የእቃ ዝርዝር ፋይናንስ',
        'modal_inventory_desc' => 'በጅምላ ለሚገዙ የዋጋ ቅናሽ እናደርጋለን ፣ ይህም የወቅቱን አዝማሚያዎች እና የአቅራቢ ቅናሾችን እንድትጠቀሙ ይረዳዎታል። በሽያጭ ጊዜ ይከፍላሉ።',
        'modal_inventory_price' => '💰 ብር 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['ለአነስተኛ ንግዶች መያዣ አያስፈልግም', 'በሽያጭ ዑደት ላይ ተመስርቶ ተለዋዋጭ ክፍያ', 'ፈጣን ማጽደቅ – በ24 ሰአት ውስጥ ገንዘብ'],
        'modal_working_title' => 'የሥራ ካፒታል ብድር',
        'modal_working_desc' => 'የኢ-ኮሜርስ ሥራዎን በፈጣን የሥራ ካፒታል መፍትሄዎቻችን በቀላሉ ያስተዳድሩ።',
        'modal_working_price' => '💰 ብር 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['ከ5,000 ብር እስከ 500,000 ብር ብድር', 'ከ3 እስከ 18 ወር የክፍያ ጊዜ', 'ምንም ድብቅ ክፍያዎች'],
        'modal_marketplace_title' => 'የገበያ ቦታ ሻጭ ፈንድ',
        'modal_marketplace_desc' => 'በአማዞን፣ ጁሚያ፣ ሾፒፋይ ወይም በማንኛውም መድረክ ላይ በሽያጭ ታሪክዎ ላይ ተመስርቶ ፈንድ።',
        'modal_marketplace_price' => '💰 እስከ 80% የወርሃዊ ሽያጭ',
        'modal_marketplace_features' => ['እስከ 80% የወርሃዊ ሽያጭ', 'ገንዘብ በቀጥታ ወደ ሂሳብዎ', 'ቀላል የመስመር ላይ ማመልከቻ'],
        'modal_invoice_title' => 'የደረሰኝ ማቀናበሪያ',
        'modal_invoice_desc' => 'ባልተከፈሉ ደረሰኞች ውስጥ የተዘጋ ገንዘብ ይክፈቱ። እስከ 90% የደረሰኝ ዋጋ ወዲያውኑ እናቀርባለን።',
        'modal_invoice_price' => '💰 እስከ 90% የደረሰኝ ዋጋ | እስከ $50,000',
        'modal_invoice_features' => ['ከ30‑90 ቀን መጠበቅ አያስፈልግም', 'ክፍያ ማስከፈል እንችላለን (አማራጭ)', 'የገንዘብ ፍሰት ወዲያውኑ ይሻሻላል'],
        'modal_mobile_title' => 'የሞባይል ገንዘብ ውህደት',
        'modal_mobile_desc' => 'የኢ-ኮሜርስ መደብርዎን ከቴሌብር፣ ሲቢኢ ብር እና ሌሎች የሞባይል ገንዘብ መድረኮች ጋር ያገናኙ።',
        'modal_mobile_price' => '💰 ነጻ ውህደት | እስከ 50,000 ብር ቅድመ ክፍያ',
        'modal_mobile_features' => ['እንከን የለሽ ኤፒአይ ውህደት', 'እስከ 50,000 ብር ድረስ ቅድመ ክፍያ', 'ሙሉ ዲጂታል'],
        'modal_consultancy_title' => 'የኢ-ኮሜርስ አማካሪ',
        'modal_consultancy_desc' => 'ባለሙያዎቻችን የመስመር ላይ መደብርዎን እንዲያሻሽሉ፣ የልወጣ ተመኖችን እንዲጨምሩ እና የፋይናንስ ስትራቴጂዎን እንዲያቅዱ ይረዷቸዋል።',
        'modal_consultancy_price' => '💰 ከ 2,000 ብር/ሰአት | ከ $40/ሰአት',
        'modal_consultancy_features' => ['ነጻ የመጀመሪያ ምክክር', 'ልዩ የእድገት እቅዶች', 'ቀጣይ ድጋፍ እና አማካሪነት']
    ],
    'ti' => [
        'site_title' => 'ማርቆስ ካሽ | ኢ-ኮሜርስ መፍትሕታት',
        'logo' => 'ማርቆስ <span>ካሽ</span>',
        'nav_home' => 'ገጽ',
        'nav_about' => 'ብዛዕባና',
        'nav_services' => 'ኣገልግሎታት',
        'nav_contact' => 'ርከብ',
        'hero_title' => 'ኣማናዊ ሓባርካ ኣብ ኢ-ኮሜርስ ፋይናንስ',
        'hero_desc' => 'ቅልጡፍ፣ ተለዋዋጭ ከምኡ’ውን እሙን መፍትሕታት ፋይናንስ ንኦንላይን ንግዲታት።',
        'hero_btn' => 'ጅምር',
        'about_title' => 'ብዛዕባ ማርቆስ ካሽ',
        'about_text' => 'ማርቆስ ካሽ ኣብ ደብረ ማርቆስን ካብኡ ንላዕልን ንስራሕ ፈጣሪታት ኢ-ኮሜርስ ንምትብባዕ ዝተዋፈረ ቀዳማይ ኣገልግሎት ፋይናንስ እዩ። ኣብ ዲጂታል ኢኮኖሚ ኣብ ዝሓለፈ ዓመታት ዘካየድናዮ ተመክሮ ንኦንላይን ንግድታት ከም ዓብዩ፣ ፍሰት ገንዘብ ከም ዘማዓልቱ እንተዀነ ከምኡ’ውን ሓደሽቲ ኣጋጣሚታት ከም ዝሕዙ ዝሕግዙ መፍትሕታት ብድሪ ንህቦም።',
        'services_title' => 'ኣገልግሎታት ኢ-ኮሜርስና',
        'inventory_title' => 'ፋይናንስ ክምችት',
        'inventory_desc' => 'ንምዕባይ ዝዓበየ ሕቶ ዘለዎም ውልቀ-ምርትታት ገንዘብ ምምላእ።',
        'working_title' => 'ብድሪ ካፒታል ስራሕ',
        'working_desc' => 'ክፍተታት ወቅታዊ ምልኣይ ወይ ዘመቻታት ግብዓት ምዝማር ብተለዋዋጭ ኩነታት ክፍሊት።',
        'marketplace_title' => 'ፈንዲት ናይ ገበያ ሸያጢ',
        'marketplace_desc' => 'ኣብ ትሕቲ ከም Amazon፣ Jumia፣ Shopify ዝኣመሰሉ መድረኻት ኣብ ታሪኽ ሽያጭካ ተመርኲሱ ብድሪ።',
        'invoice_title' => 'ምዝገባ ደረሰኝ',
        'invoice_desc' => 'ዘይተኸፍለ ደረሰኝታት ብቑሩብ ገንዘብ ምግባር።',
        'mobile_title' => 'ምትሕሓዝ ገንዘብ ሞባይል',
        'mobile_desc' => 'መፍትሕታት ክፍሊት ብተሌብር፣ ሲቢኢ ብርን ካልኦት መድረኻት ገንዘብ ሞባይል።',
        'consultancy_title' => 'ምኽሪ ኢ-ኮሜርስ',
        'consultancy_desc' => 'ምኽሪ ባለሙዋ ኣብ ዕብየት መደብር ኦንላይን፣ ዲጂታል ግብዓት ከምኡ’ውን ምድላው ፋይናንስ።',
        'pricing_title' => 'ዝርዝር ዋጋ ምርትታት',
        'show_pricing_btn' => '📋 ዝርዝር ዋጋ ርኣይ',
        'hide_pricing_btn' => '🔒 ዝርዝር ሕባእ',
        'local_price' => 'ኢትዮጵያ (ብር) – 20% ቅናሽ',
        'intl_price' => 'ዓለምለኻዊ (ዶላር/ዩሮ)',
        'product_name' => 'ምርት',
        'price_local' => 'ዋጋ (ብር)',
        'price_intl' => 'ዋጋ (ዶላር)',
        'product_names' => [
            'ፕሪሚየም ስማርትፎን',
            'ገመድ ኣልባ ሄድፎን',
            'ላፕቶፕ ቦርሳ',
            'ስማርት ሰዓት',
            'ፓወር ባንክ 20000mAh',
            'ብሉቱዝ ስፒከር'
        ],
        'product_prices_local' => [
            '12,000 (ካብ 15,000 ቅናሽ)',
            '2,400 (ካብ 3,000 ቅናሽ)',
            '800 (ካብ 1,000 ቅናሽ)',
            '3,200 (ካብ 4,000 ቅናሽ)',
            '1,600 (ካብ 2,000 ቅናሽ)',
            '2,000 (ካብ 2,500 ቅናሽ)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* 20% ቅናሽ ንደቀኢትዮጵያ ዝገዝኡ ተግባራዊ ይኸውን።',
        'contact_title' => 'ምሕደራ ሕቶ',
        'form_name' => 'ምሉእ ስም *',
        'form_phone' => 'ቁጽሪ ተሌፎን *',
        'form_email' => 'ኢመይል *',
        'form_message' => 'መልእኽቲ (ኣማራጺ)',
        'form_submit' => 'ሰድድ',
        'success_msg' => '✅ ምዝገባ ተዓወተ! ቀረባ ክንራኸበኩም ኢና።',
        'error_msg' => 'በጃኹም ኩሉ ኣድላዪ ሓበሬታ ምሉእ።',
        'footer_text' => '© 2026 ማርቆስ ካሽ። ኩሉ መሰል ተሓሊዙ።',
        'footer_location' => 'ኣብ ደብረ ማርቆስን ኣብ ምሉእ ኢትዮጵያን እንከውን።',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => 'ዋጋ ሕተቱ →',
        'modal_inventory_title' => 'ፋይናንስ ክምችት',
        'modal_inventory_desc' => 'ንዓበይቲ ሕቶ ቅናሽ ንህብ ፣ ኣብ ወቅታዊ ኣጋጣሚታት ክትጠቀሙ ትኽእሉ። ከም ዝሸጡ ክትከፍሉ።',
        'modal_inventory_price' => '💰 ብር 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['ለአነስተኛ ንግዶች መያዣ አያስፈልግም', 'በሽያጭ ዑደት ላይ ተመስርቶ ተለዋዋጭ ክፍያ', 'ፈጣን ማጽደቅ – በ24 ሰአት ውስጥ ገንዘብ'],
        'modal_working_title' => 'ብድሪ ካፒታል ስራሕ',
        'modal_working_desc' => 'ንስራሕ ኢ-ኮሜርስካ ምስትንካሕ ብቅልጡፍ መፍትሕታት ካፒታል ስራሕ።',
        'modal_working_price' => '💰 ብር 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['ከ5,000 ብር እስከ 500,000 ብር ብድር', 'ከ3 እስከ 18 ወር የክፍያ ጊዜ', 'ምንም ድብቅ ክፍያዎች'],
        'modal_marketplace_title' => 'ፈንዲት ናይ ገበያ ሸያጢ',
        'modal_marketplace_desc' => 'ኣብ መድረኽ ሽያጭካ ተመርኲሱ ፈንዲት።',
        'modal_marketplace_price' => '💰 ክሳብ 80% ናይ ወርሓዊ ሽያጭ',
        'modal_marketplace_features' => ['እስከ 80% የወርሃዊ ሽያጭ', 'ገንዘብ በቀጥታ ወደ ሂሳብዎ', 'ቀላል የመስመር ላይ ማመልከቻ'],
        'modal_invoice_title' => 'ምዝገባ ደረሰኝ',
        'modal_invoice_desc' => 'ኣብ ዘይተኸፍለ ደረሰኝ ዘሎ ገንዘብ ክፈቱ።',
        'modal_invoice_price' => '💰 ክሳብ 90% ዋጋ ደረሰኝ | ክሳብ $50,000',
        'modal_invoice_features' => ['ከ30‑90 ቀን መጠበቅ አያስፈልግም', 'ክፍያ ማስከፈል እንችላለን (አማራጭ)', 'የገንዘብ ፍሰት ወዲያውኑ ይሻሻላል'],
        'modal_mobile_title' => 'ምትሕሓዝ ገንዘብ ሞባይል',
        'modal_mobile_desc' => 'ምትሕሓዝ ምስ ተሌብር፣ ሲቢኢ ብርን ካልኦት።',
        'modal_mobile_price' => '💰 ነጻ ውህደት | እስከ 50,000 ብር ቅድመ ክፍያ',
        'modal_mobile_features' => ['እንከን የለሽ ኤፒአይ ውህደት', 'እስከ 50,000 ብር ድረስ ቅድመ ክፍያ', 'ሙሉ ዲጂታል'],
        'modal_consultancy_title' => 'ምኽሪ ኢ-ኮሜርስ',
        'modal_consultancy_desc' => 'ንመደብርካ ምምሕያሽ፣ ምዕባይ ከምኡ’ውን ምድላው ፋይናንስ።',
        'modal_consultancy_price' => '💰 ካብ 2,000 ብር/ሰዓት | ካብ $40/ሰዓት',
        'modal_consultancy_features' => ['ነጻ የመጀመሪያ ምክክር', 'ልዩ የእድገት እቅዶች', 'ቀጣይ ድጋፍ እና አማካሪነት']
    ],
    'om' => [
        'site_title' => 'Markos Cash | Furmaata E‑commerce',
        'logo' => 'Markos <span>Cash</span>',
        'nav_home' => 'Mana',
        'nav_about' => 'Waa’ee Keenya',
        'nav_services' => 'Tajaajiloota',
        'nav_contact' => 'Quunnamti',
        'hero_title' => 'Hiriyaa Amantamaa Keessan Daldala E‑commerce keessatti',
        'hero_desc' => 'Furmaata maallaqa saffisaa, jijjiramuu danda’u amanamaa kan daldala internetiif.',
        'hero_btn' => 'Eegali',
        'about_title' => 'Waa’ee Markos Cash',
        'about_text' => 'Markos Cash tajaajilaa maallaqaaf ogeessa kan daldaltoota E‑commerce Debremarkos fi biyya keenya keessatti jajjabeessuuf waan hojjetu dha. Kaka’umsa dijitaalaa keessatti waggaa hedduu muuxannoo qabnuun furmaata liqii kan daldala interneti guddisuuf, maallaqa to’achuuf, carraa haaraa fudhachuuf isin gargaaru ni kenna.',
        'services_title' => 'Tajaajiloota E‑commerce Keenya',
        'inventory_title' => 'Maallaqa Kuusaa Alaabaa',
        'inventory_desc' => 'Baay’ina alaabaa barbaachisaa guutuf maallaqa argadhaa.',
        'working_title' => 'Liqii Hojii',
        'working_desc' => 'Yeroo hawaasaa keessa jijjirama fiduu ykn kaffaltii jijjiramuu danda’udhaan daldala babal’isaa.',
        'marketplace_title' => 'Gatii Daldala Gabaa',
        'marketplace_desc' => 'Liqii bu’uura gurguraa keessan irratti kan hundaa’e Amazon, Jumia, Shopify irratti.',
        'invoice_title' => 'Qulqulleeffama Bilbilaa',
        'invoice_desc' => 'Bilbilaa hin kaffalamne maallaqa addaan baasaa.',
        'mobile_title' => 'Walitti Makuu Maallaqa Mobayilii',
        'mobile_desc' => 'Furmaata kaffaltii Telebirr, CBE Birr fi kanneen biroo wajjin.',
        'consultancy_title' => 'Gorsa E‑commerce',
        'consultancy_desc' => 'Gorsa ogeessaa suuqii keessan babal’isuuf, geessisuu dijitaalaa fi karoora maallaqaaf.',
        'pricing_title' => 'Tarree Gatii Oomisha',
        'show_pricing_btn' => '📋 Tarree Gatii Ilaali',
        'hide_pricing_btn' => '🔒 Tarree Gatii Dhoksi',
        'local_price' => 'Itoophiyaa (Birrii) – 20% Hir’ina',
        'intl_price' => 'Addunyaa (USD/EUR)',
        'product_name' => 'Oomisha',
        'price_local' => 'Gatii (Birrii)',
        'price_intl' => 'Gatii (USD)',
        'product_names' => [
            'Premium Smartphone',
            'Wireless Headphones',
            'Laptop Bag',
            'Smart Watch',
            'Power Bank 20000mAh',
            'Bluetooth Speaker'
        ],
        'product_prices_local' => [
            '12,000 (15,000 irraa hir’ina)',
            '2,400 (3,000 irraa hir’ina)',
            '800 (1,000 irraa hir’ina)',
            '3,200 (4,000 irraa hir’ina)',
            '1,600 (2,000 irraa hir’ina)',
            '2,000 (2,500 irraa hir’ina)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* Hir’ina 20% namoota Itoophiyaa keessatti bitanif hojiirra oola.',
        'contact_title' => 'Bilbilaan Wayyaa Kadhadhu',
        'form_name' => 'Maqaa Guutuu *',
        'form_phone' => 'Lakkoofsa Bilbilaa *',
        'form_email' => 'Imeelii *',
        'form_message' => 'Ergaa (Filannoo)',
        'form_submit' => 'Ergi',
        'success_msg' => '✅ Galmee milkaa’e! Dafnee si quunnanna.',
        'error_msg' => 'Maaloo odeeffannoo barbaachisaa hundaa guuti.',
        'footer_text' => '© 2026 Markos Cash. Mirgaan hundi eegama.',
        'footer_location' => 'Debremarkos fi Itoophiyaa guutuu keessatti tajaajilna.',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => 'Gatii Kadhadhu →',
        'modal_inventory_title' => 'Maallaqa Kuusaa Alaabaa',
        'modal_inventory_desc' => 'Baqqee bittootaaf hir’ina ni kennina, kunis carraa yeroo fi dhiyeessitoota fayyadamtanii alaabaa baay’inaan bitachuu isin gargaara.',
        'modal_inventory_price' => '💰 Birrii 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['Daldaltoota xixiqqoof kaameentii hin barbaadu', 'Kaffaltii bu’uura gurguraa irratti jijjiramuu danda’a', 'Saffisaan mirkaneeffama – maallaqa sa’aatii 24 keessatti'],
        'modal_working_title' => 'Liqii Hojii',
        'modal_working_desc' => 'Daldala keessan jijjiramuu danda’uudhaan gargaaraa.',
        'modal_working_price' => '💰 Birrii 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['Liqii 5,000 – 500,000 Birrii', 'Kaffaltii ji’a 3‑18', 'Gatii ifa'],
        'modal_marketplace_title' => 'Gatii Daldala Gabaa',
        'modal_marketplace_desc' => 'Bu’uura gurguraa keessan irratti liqii argachaa.',
        'modal_marketplace_price' => '💰 Hanga 80% gurguraa ji’aa',
        'modal_marketplace_features' => ['Hanga 80% gurguraa', 'Maallaqa dirqee', 'Applikeeshin salphaa'],
        'modal_invoice_title' => 'Qulqulleeffama Bilbilaa',
        'modal_invoice_desc' => 'Bilbilaa hin kaffalamne maallaqa argachaa.',
        'modal_invoice_price' => '💰 Hanga 90% bilbilaa | Hanga $50,000',
        'modal_invoice_features' => ['Eeggachuu hin barbaadu', 'Walitti qabuu ni goona', 'Fayyadama maallaqaa fooyyessi'],
        'modal_mobile_title' => 'Walitti Makuu Maallaqa Mobayilii',
        'modal_mobile_desc' => 'Telebirr, CBE Birr wajjin makuu.',
        'modal_mobile_price' => '💰 Walitti makuu bilisa | Maallaqa dursee hanga 50,000 Birrii',
        'modal_mobile_features' => ['API salphaa', 'Maallaqa dursee hanga 50,000 Birrii', 'Dijitaalaa guutuu'],
        'modal_consultancy_title' => 'Gorsa E‑commerce',
        'modal_consultancy_desc' => 'Suuqii keessan fooyyessaa, geessisuu fi karoora maallaqaaf.',
        'modal_consultancy_price' => '💰 Birrii 2,000/sa’aatii jalqabaa | $40/sa’aatii jalqabaa',
        'modal_consultancy_features' => ['Gorsa jalqabaa bilisa', 'Karoora guddinaa murtaa’e', 'Gargaarsa itti fufaa']
    ],
    'zh' => [
        'site_title' => 'Markos Cash | 电商解决方案',
        'logo' => 'Markos <span>Cash</span>',
        'nav_home' => '首页',
        'nav_about' => '关于我们',
        'nav_services' => '服务',
        'nav_contact' => '联系我们',
        'hero_title' => '您值得信赖的电商金融伙伴',
        'hero_desc' => '为在线企业提供快速、灵活、可靠的资金解决方案。',
        'hero_btn' => '开始',
        'about_title' => '关于 Markos Cash',
        'about_text' => 'Markos Cash 是一家致力于为德布雷马科斯及周边地区电商创业者赋能的金融服务提供商。凭借多年的数字经济经验，我们提供定制化贷款方案，帮助在线企业发展、管理现金流、抓住新机遇。',
        'services_title' => '我们的电商服务',
        'inventory_title' => '库存融资',
        'inventory_desc' => '获取资金，采购高需求产品，不占用运营资金。',
        'working_title' => '营运资金贷款',
        'working_desc' => '灵活还款期限，填补季节性缺口或扩大营销活动。',
        'marketplace_title' => '市场卖家融资',
        'marketplace_desc' => '基于您在亚马逊、Jumia、Shopify等平台的销售历史提供贷款。',
        'invoice_title' => '发票保理',
        'invoice_desc' => '将未付发票立即变现，保持业务顺畅。',
        'mobile_title' => '移动支付集成',
        'mobile_desc' => '通过 Telebirr、CBE Birr 等移动支付平台提供支付解决方案和预付款。',
        'consultancy_title' => '电商咨询',
        'consultancy_desc' => '专家建议：优化您的在线商店、数字营销和财务规划。',
        'pricing_title' => '产品价格清单',
        'show_pricing_btn' => '📋 显示价格清单',
        'hide_pricing_btn' => '🔒 隐藏价格清单',
        'local_price' => '埃塞俄比亚 (ETB) – 8折优惠',
        'intl_price' => '国际 (美元/欧元)',
        'product_name' => '产品',
        'price_local' => '价格 (ETB)',
        'price_intl' => '价格 (USD)',
        'product_names' => [
            '高端智能手机',
            '无线耳机',
            '笔记本电脑包',
            '智能手表',
            '20000mAh 充电宝',
            '蓝牙音箱'
        ],
        'product_prices_local' => [
            '12,000 (原价15,000)',
            '2,400 (原价3,000)',
            '800 (原价1,000)',
            '3,200 (原价4,000)',
            '1,600 (原价2,000)',
            '2,000 (原价2,500)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* 埃塞俄比亚买家享受20%折扣。',
        'contact_title' => '请求回电',
        'form_name' => '全名 *',
        'form_phone' => '电话号码 *',
        'form_email' => '电子邮箱 *',
        'form_message' => '留言 (可选)',
        'form_submit' => '发送请求',
        'success_msg' => '✅ 注册成功！我们将尽快联系您。',
        'error_msg' => '请填写所有必填项。',
        'footer_text' => '© 2026 Markos Cash. 保留所有权利。',
        'footer_location' => '服务覆盖德布雷马科斯及全埃塞俄比亚。',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => '请求报价 →',
        'modal_inventory_title' => '库存融资',
        'modal_inventory_desc' => '大宗采购可享受折扣，帮助您把握季节趋势和供应商优惠。随销售进度还款。',
        'modal_inventory_price' => '💰 ETB 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['中小企业无需抵押', '基于销售周期的灵活还款', '快速审批，24小时内到账'],
        'modal_working_title' => '营运资金贷款',
        'modal_working_desc' => '用于营销活动、招聘或应急支出，灵活期限3-18个月。',
        'modal_working_price' => '💰 ETB 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['贷款额5,000 – 500,000 ETB', '还款期3-18个月', '透明费率，无隐藏费用'],
        'modal_marketplace_title' => '市场卖家融资',
        'modal_marketplace_desc' => '根据您在电商平台的销售记录融资，不只看信用评分。',
        'modal_marketplace_price' => '💰 最高可贷月销售额的80%',
        'modal_marketplace_features' => ['最高可贷月销售额的80%', '资金直接入账', '简单在线申请'],
        'modal_invoice_title' => '发票保理',
        'modal_invoice_desc' => '立即获得未付发票金额的90%，加速现金流。',
        'modal_invoice_price' => '💰 发票金额的90% | 高达$50,000',
        'modal_invoice_features' => ['无需等待30-90天', '可选代收账款', '即刻改善现金流'],
        'modal_mobile_title' => '移动支付集成',
        'modal_mobile_desc' => '集成 Telebirr、CBE Birr 等平台，提供基于交易记录的预付款。',
        'modal_mobile_price' => '💰 免费集成 | 最高预付款50,000 ETB',
        'modal_mobile_features' => ['无缝API集成', '最高预付款50,000 ETB', '完全数字化，无纸化'],
        'modal_consultancy_title' => '电商咨询',
        'modal_consultancy_desc' => '优化您的在线商店，提高转化率，规划财务战略。',
        'modal_consultancy_price' => '💰 从2,000 ETB/小时起 | 从$40/小时起',
        'modal_consultancy_features' => ['免费初次咨询', '定制增长计划', '持续支持与指导']
    ],
    'ar' => [
        'site_title' => 'ماركوس كاش | حلول التجارة الإلكترونية',
        'logo' => 'ماركوس <span>كاش</span>',
        'nav_home' => 'الرئيسية',
        'nav_about' => 'معلومات عنا',
        'nav_services' => 'الخدمات',
        'nav_contact' => 'اتصل بنا',
        'hero_title' => 'شريكك الموثوق في تمويل التجارة الإلكترونية',
        'hero_desc' => 'حلول تمويل سريعة ومرنة وموثوقة للأعمال عبر الإنترنت.',
        'hero_btn' => 'ابدأ الآن',
        'about_title' => 'عن ماركوس كاش',
        'about_text' => 'ماركوس كاش هو مزود خدمة مالية رائد مكرس لتمكين رواد الأعمال في التجارة الإلكترونية في ديبري ماركوس وما بعدها. من خلال سنوات من الخبرة في الاقتصاد الرقمي، نقدم حلول إقراض مخصصة لمساعدة الأعمال عبر الإنترنت على النمو وإدارة التدفق النقدي واغتنام الفرص الجديدة.',
        'services_title' => 'خدمات التجارة الإلكترونية',
        'inventory_title' => 'تمويل المخزون',
        'inventory_desc' => 'احصل على أموال لتخزين المنتجات عالية الطلب دون تقييد رأس المال العامل.',
        'working_title' => 'قروض رأس المال العامل',
        'working_desc' => 'سد الفجوات الموسمية أو توسيع حملاتك التسويقية بشروط سداد مرنة.',
        'marketplace_title' => 'تمويل بائع السوق',
        'marketplace_desc' => 'قروض بناءً على سجل مبيعاتك على منصات مثل أمازون، جوميا، شوبيفاي.',
        'invoice_title' => 'تخصيم الفواتير',
        'invoice_desc' => 'حوّل الفواتير غير المدفوعة إلى نقد فوري للحفاظ على سير عملياتك بسلاسة.',
        'mobile_title' => 'تكامل النقود عبر الهاتف المحمول',
        'mobile_desc' => 'حلول دفع وسلف نقدية عبر Telebirr و CBE Birr وغيرها.',
        'consultancy_title' => 'استشارات التجارة الإلكترونية',
        'consultancy_desc' => 'نصائح الخبراء لتوسيع متجرك الإلكتروني، التسويق الرقمي، والتخطيط المالي.',
        'pricing_title' => 'قائمة أسعار المنتجات',
        'show_pricing_btn' => '📋 عرض قائمة الأسعار',
        'hide_pricing_btn' => '🔒 إخفاء القائمة',
        'local_price' => 'إثيوبيا (ETB) – خصم 20%',
        'intl_price' => 'دولي (USD/EUR)',
        'product_name' => 'المنتج',
        'price_local' => 'السعر (ETB)',
        'price_intl' => 'السعر (USD)',
        'product_names' => [
            'هاتف ذكي متميز',
            'سماعات لاسلكية',
            'حقيبة لابتوب',
            'ساعة ذكية',
            'باور بانك 20000mAh',
            'سماعة بلوتوث'
        ],
        'product_prices_local' => [
            '12,000 (كان 15,000)',
            '2,400 (كان 3,000)',
            '800 (كان 1,000)',
            '3,200 (كان 4,000)',
            '1,600 (كان 2,000)',
            '2,000 (كان 2,500)'
        ],
        'product_prices_intl' => [
            '$150',
            '$30',
            '$10',
            '$40',
            '$20',
            '$25'
        ],
        'discount_note' => '* خصم 20% للمشترين الإثيوبيين.',
        'contact_title' => 'طلب معاودة الاتصال',
        'form_name' => 'الاسم الكامل *',
        'form_phone' => 'رقم الهاتف *',
        'form_email' => 'البريد الإلكتروني *',
        'form_message' => 'الرسالة (اختياري)',
        'form_submit' => 'إرسال الطلب',
        'success_msg' => '✅ تم التسجيل بنجاح! سنتصل بك قريباً.',
        'error_msg' => 'يرجى ملء جميع الحقول المطلوبة.',
        'footer_text' => '© 2026 ماركوس كاش. جميع الحقوق محفوظة.',
        'footer_location' => 'نخدم ديبري ماركوس وكل إثيوبيا.',
        'footer_contact' => 'shiferawbaleh7@gmail.com | +251 943607236 | +251 999218961',
        'modal_request' => 'طلب عرض سعر →',
        'modal_inventory_title' => 'تمويل المخزون',
        'modal_inventory_desc' => 'خصومات للمشتريات بالجملة تساعدك على الاستفادة من الاتجاهات الموسمية وعروض الموردين. السداد مع البيع.',
        'modal_inventory_price' => '💰 ETB 5,000 – 200,000  |  $100 – $4,000',
        'modal_inventory_features' => ['لا حاجة لضمانات للشركات الصغيرة', 'سداد مرن حسب دورة المبيعات', 'موافقة سريعة – أموال خلال 24 ساعة'],
        'modal_working_title' => 'قروض رأس المال العامل',
        'modal_working_desc' => 'حافظ على سير أعمال التجارة الإلكترونية بسلاسة باستخدام حلول رأس المال العامل السريعة.',
        'modal_working_price' => '💰 ETB 10,000 – 500,000  |  $200 – $10,000',
        'modal_working_features' => ['قروض من 5,000 إلى 500,000 ETB', 'فترات سداد من 3 إلى 18 شهراً', 'لا رسوم خفية – أسعار شفافة'],
        'modal_marketplace_title' => 'تمويل بائع السوق',
        'modal_marketplace_desc' => 'تمويل بناءً على تاريخ مبيعاتك على أمازون، جوميا، شوبيفاي أو أي منصة أخرى.',
        'modal_marketplace_price' => '💰 ما يصل إلى 80% من مبيعاتك الشهرية',
        'modal_marketplace_features' => ['ما يصل إلى 80% من المبيعات الشهرية', 'إيداع الأموال مباشرة في حسابك', 'طلب بسيط عبر الإنترنت'],
        'modal_invoice_title' => 'تخصيم الفواتير',
        'modal_invoice_desc' => 'أطلق العنان للنقد المحتجز في الفواتير غير المدفوعة. نقدم لك ما يصل إلى 90% من قيمة الفاتورة فوراً.',
        'modal_invoice_price' => '💰 90% من قيمة الفاتورة | ما يصل إلى $50,000',
        'modal_invoice_features' => ['لا انتظار 30‑90 يوماً', 'يمكننا تحصيل المدفوعات (اختياري)', 'تحسين التدفق النقدي فوراً'],
        'modal_mobile_title' => 'تكامل النقود عبر الهاتف المحمول',
        'modal_mobile_desc' => 'دمج متجرك الإلكتروني مع Telebirr و CBE Birr وغيرها. سلف نقدية بناءً على تاريخ معاملات النقود عبر الهاتف.',
        'modal_mobile_price' => '💰 تكامل مجاني | سلف نقدية تصل إلى 50,000 ETB',
        'modal_mobile_features' => ['تكامل API سلس', 'سلف نقدية تصل إلى 50,000 ETB', 'رقمي بالكامل – بدون أوراق'],
        'modal_consultancy_title' => 'استشارات التجارة الإلكترونية',
        'modal_consultancy_desc' => 'خبراؤنا يساعدونك في تحسين متجرك الإلكتروني، زيادة معدلات التحويل، وتخطيط استراتيجيتك المالية.',
        'modal_consultancy_price' => '💰 من 2,000 ETB/ساعة | من $40/ساعة',
        'modal_consultancy_features' => ['استشارة أولية مجانية', 'خطط نمو مخصصة', 'دعم وتوجيه مستمر']
    ]
];

$t = $translations[$lang];
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['site_title'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* (All CSS styles from previous working version – unchanged) */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #e0f2e9; padding: 20px; }
        body::before { content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-image: radial-gradient(rgba(0,0,0,0.02) 1px, transparent 1px); background-size: 20px 20px; pointer-events: none; z-index: 0; }
        .container { max-width: 1200px; margin: 0 auto; position: relative; z-index: 1; }
        .lang-bar { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 1rem; flex-wrap: wrap; }
        .lang-btn { background: #fff; border: 1px solid #1a472a; padding: 5px 12px; border-radius: 20px; cursor: pointer; font-size: 0.9rem; font-weight: 500; transition: all 0.2s; }
        .lang-btn.active { background: #1a472a; color: #fff; }
        .lang-btn:hover { background: #ffcc00; color: #1a472a; border-color: #ffcc00; }
        header { background: linear-gradient(135deg, #1a472a, #0e2a1a); color: #fff; padding: 1rem 2rem; border-radius: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .logo { font-size: 1.8rem; font-weight: 700; }
        .logo span { color: #ffcc00; }
        nav a { color: #fff; text-decoration: none; margin-left: 1.5rem; font-weight: 500; transition: color 0.3s; }
        nav a:hover { color: #ffcc00; }
        .hero { background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('https://images.pexels.com/photos/730564/pexels-photo-730564.jpeg?auto=compress&cs=tinysrgb&w=1600'); background-size: cover; background-position: center; border-radius: 20px; padding: 4rem 2rem; text-align: center; color: white; margin-bottom: 2rem; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .hero h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.2rem; margin-bottom: 2rem; }
        .btn { display: inline-block; background: #ffcc00; color: #1a472a; padding: 0.8rem 2rem; border-radius: 40px; text-decoration: none; font-weight: bold; transition: transform 0.3s, box-shadow 0.3s; border: none; cursor: pointer; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .btn:hover { transform: scale(1.05); background: #ffdd44; box-shadow: 0 6px 12px rgba(0,0,0,0.15); }
        .section-title { text-align: center; font-size: 2rem; margin: 2rem 0; color: #e6b800; position: relative; display: inline-block; left: 50%; transform: translateX(-50%); padding-bottom: 0.5rem; }
        .section-title::after { content: ""; position: absolute; bottom: 0; left: 25%; width: 50%; height: 3px; background: #ffcc00; border-radius: 2px; }
        .about { background: white; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .about p { max-width: 800px; margin: 0 auto; font-size: 1.1rem; color: #333; line-height: 1.6; }
        .services-section { background: #e6f0ff; border-radius: 24px; padding: 1rem 2rem 2rem 2rem; margin-bottom: 2rem; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 1rem; }
        .service-card { background: white; border-radius: 16px; padding: 2rem; text-align: center; box-shadow: 0 8px 15px rgba(0,0,0,0.05); transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .service-card i { font-size: 2.5rem; color: #ffcc00; margin-bottom: 1rem; }
        .service-card h3 { margin-bottom: 0.5rem; color: #1a472a; }
        .service-card p { color: #555; }
        .pricing-wrapper { background: white; border-radius: 20px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .toggle-pricing-btn { display: block; width: fit-content; margin: 0 auto 1rem auto; background: #1a472a; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 40px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .toggle-pricing-btn:hover { background: #ffcc00; color: #1a472a; }
        .pricing-table { display: none; overflow-x: auto; }
        .pricing-table.show { display: block; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #1a472a; color: white; }
        tr:hover { background: #f9f9f9; }
        .price-note { text-align: center; font-size: 0.9rem; color: #666; margin-top: 1rem; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); align-items: center; justify-content: center; }
        .modal-content { background: white; max-width: 600px; width: 90%; border-radius: 20px; padding: 2rem; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        .close-modal { position: absolute; top: 15px; right: 20px; font-size: 1.5rem; cursor: pointer; color: #888; }
        .close-modal:hover { color: #000; }
        .modal-image { width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 1rem; }
        .modal h3 { font-size: 1.8rem; margin-bottom: 0.5rem; color: #1a472a; }
        .modal-price { font-size: 1.2rem; font-weight: bold; color: #e6b800; background: #f5f5f5; display: inline-block; padding: 0.3rem 0.8rem; border-radius: 20px; margin: 0.5rem 0 1rem; }
        .modal p { margin: 1rem 0; line-height: 1.6; color: #555; }
        .modal ul { margin: 1rem 0 1rem 1.5rem; color: #555; }
        .modal li { margin-bottom: 0.5rem; }
        .contact-form { background: white; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1rem; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        button[type="submit"] { background: #ffcc00; color: #1a472a; border: none; padding: 12px 24px; border-radius: 40px; font-weight: bold; cursor: pointer; }
        .alert { padding: 10px; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        footer { background: #0e2a1a; color: #ccc; text-align: center; padding: 2rem; border-radius: 16px; margin-top: 2rem; }
        footer a { color: #ffcc00; text-decoration: none; }
        @media (max-width: 768px) { header { flex-direction: column; gap: 1rem; } nav a { margin: 0 0.8rem; } .hero h1 { font-size: 2rem; } }
    </style>
</head>
<body>
<div class="container">
    <div class="lang-bar">
        <a href="?lang=en" class="lang-btn <?= $lang == 'en' ? 'active' : '' ?>">English</a>
        <a href="?lang=am" class="lang-btn <?= $lang == 'am' ? 'active' : '' ?>">አማርኛ</a>
        <a href="?lang=ti" class="lang-btn <?= $lang == 'ti' ? 'active' : '' ?>">ትግርኛ</a>
        <a href="?lang=om" class="lang-btn <?= $lang == 'om' ? 'active' : '' ?>">Afaan Oromoo</a>
        <a href="?lang=zh" class="lang-btn <?= $lang == 'zh' ? 'active' : '' ?>">中文</a>
        <a href="?lang=ar" class="lang-btn <?= $lang == 'ar' ? 'active' : '' ?>">العربية</a>
    </div>

    <header>
        <div class="logo"><?= $t['logo'] ?></div>
        <nav>
            <a href="#"><?= $t['nav_home'] ?></a>
            <a href="#about"><?= $t['nav_about'] ?></a>
            <a href="#services"><?= $t['nav_services'] ?></a>
            <a href="#contact"><?= $t['nav_contact'] ?></a>
        </nav>
    </header>

    <div class="hero">
        <h1><?= $t['hero_title'] ?></h1>
        <p><?= $t['hero_desc'] ?></p>
        <a href="#contact" class="btn"><?= $t['hero_btn'] ?></a>
    </div>

    <div id="about" class="about">
        <h2 class="section-title"><?= $t['about_title'] ?></h2>
        <p><?= $t['about_text'] ?></p>
    </div>

    <div id="services" class="services-section">
        <h2 class="section-title"><?= $t['services_title'] ?></h2>
        <div class="services-grid">
            <?php
            $services = ['inventory', 'working', 'marketplace', 'invoice', 'mobile', 'consultancy'];
            $icons = ['fa-shopping-cart', 'fa-chart-line', 'fa-store', 'fa-file-invoice-dollar', 'fa-mobile-alt', 'fa-chalkboard-teacher'];
            foreach ($services as $index => $s) {
                echo '<div class="service-card" onclick="openModal(\'' . $s . '\')">
                        <i class="fas ' . $icons[$index] . '"></i>
                        <h3>' . $t[$s . '_title'] . '</h3>
                        <p>' . $t[$s . '_desc'] . '</p>
                    </div>';
            }
            ?>
        </div>
    </div>

    <div class="pricing-wrapper">
        <button id="togglePricingBtn" class="toggle-pricing-btn"><?= $t['show_pricing_btn'] ?></button>
        <div id="pricingTable" class="pricing-table">
            <h2 class="section-title" style="margin-top:0;"><?= $t['pricing_title'] ?></h2>
            <table>
                <thead>
                    <tr><th><?= $t['product_name'] ?></th><th><?= $t['local_price'] ?></th><th><?= $t['intl_price'] ?></th></tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($t['product_names']); $i++): ?>
                    <tr>
                        <td><?= $t['product_names'][$i] ?></td>
                        <td><?= $t['product_prices_local'][$i] ?> ETB</td>
                        <td><?= $t['product_prices_intl'][$i] ?></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
            <div class="price-note"><?= $t['discount_note'] ?></div>
        </div>
    </div>

    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>

    <div id="contact" class="contact-form">
        <h2 class="section-title"><?= $t['contact_title'] ?></h2>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $t['success_msg'] ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= $t['error_msg'] ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label><?= $t['form_name'] ?></label>
                <input type="text" name="fullname" required>
            </div>
            <div class="form-group">
                <label><?= $t['form_phone'] ?></label>
                <input type="tel" name="phone" required>
            </div>
            <div class="form-group">
                <label><?= $t['form_email'] ?></label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label><?= $t['form_message'] ?></label>
                <textarea name="message" rows="3"></textarea>
            </div>
            <button type="submit" name="register"><?= $t['form_submit'] ?></button>
        </form>
    </div>

    <footer>
        <p><?= $t['footer_text'] ?></p>
        <p><?= $t['footer_location'] ?></p>
        <p><?= $t['footer_contact'] ?></p>
    </footer>
</div>

<script>
    const lang = <?= json_encode($lang) ?>;
    const translations = <?= json_encode($translations[$lang]) ?>;

    const modalData = {
        inventory: {
            title: translations.modal_inventory_title,
            image: "https://images.pexels.com/photos/4482900/pexels-photo-4482900.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_inventory_desc,
            price: translations.modal_inventory_price,
            features: translations.modal_inventory_features
        },
        working: {
            title: translations.modal_working_title,
            image: "https://images.pexels.com/photos/669615/pexels-photo-669615.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_working_desc,
            price: translations.modal_working_price,
            features: translations.modal_working_features
        },
        marketplace: {
            title: translations.modal_marketplace_title,
            image: "https://images.pexels.com/photos/7718815/pexels-photo-7718815.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_marketplace_desc,
            price: translations.modal_marketplace_price,
            features: translations.modal_marketplace_features
        },
        invoice: {
            title: translations.modal_invoice_title,
            image: "https://images.pexels.com/photos/4386324/pexels-photo-4386324.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_invoice_desc,
            price: translations.modal_invoice_price,
            features: translations.modal_invoice_features
        },
        mobile: {
            title: translations.modal_mobile_title,
            image: "https://images.pexels.com/photos/5793918/pexels-photo-5793918.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_mobile_desc,
            price: translations.modal_mobile_price,
            features: translations.modal_mobile_features
        },
        consultancy: {
            title: translations.modal_consultancy_title,
            image: "https://images.pexels.com/photos/3183150/pexels-photo-3183150.jpeg?auto=compress&cs=tinysrgb&w=600",
            description: translations.modal_consultancy_desc,
            price: translations.modal_consultancy_price,
            features: translations.modal_consultancy_features
        }
    };

    function openModal(serviceId) {
        const data = modalData[serviceId];
        if (!data) return;
        const modal = document.getElementById('serviceModal');
        const modalBody = document.getElementById('modal-body');
        modalBody.innerHTML = `
            <img class="modal-image" src="${data.image}" alt="${data.title}">
            <h3>${data.title}</h3>
            <div class="modal-price">${data.price}</div>
            <p>${data.description}</p>
            <ul>
                ${data.features.map(f => `<li>✔️ ${f}</li>`).join('')}
            </ul>
            <a href="#contact" class="btn" onclick="closeModal()">${translations.modal_request}</a>
        `;
        modal.style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('serviceModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('serviceModal');
        if (event.target === modal) modal.style.display = 'none';
    };

    const toggleBtn = document.getElementById('togglePricingBtn');
    const pricingTable = document.getElementById('pricingTable');
    toggleBtn.addEventListener('click', function() {
        if (pricingTable.classList.contains('show')) {
            pricingTable.classList.remove('show');
            toggleBtn.textContent = translations.show_pricing_btn;
        } else {
            pricingTable.classList.add('show');
            toggleBtn.textContent = translations.hide_pricing_btn;
        }
    });
</script>
</body>
</html>