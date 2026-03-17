<?php
/**
 * Language System for Super Sub Jersey Store
 * Supports English and Swahili languages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default language if not set
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en'; // Default to English
}

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'sw'])) {
    $_SESSION['language'] = $_GET['lang'];
    
    // Redirect to remove lang parameter from URL
    $current_url = $_SERVER['REQUEST_URI'];
    $clean_url = strtok($current_url, '?');
    
    // Preserve other query parameters except lang
    $query_params = $_GET;
    unset($query_params['lang']);
    
    if (!empty($query_params)) {
        $clean_url .= '?' . http_build_query($query_params);
    }
    
    header('Location: ' . $clean_url);
    exit;
}

// Current language
$current_language = $_SESSION['language'];

/**
 * Language translations array
 */
$translations = [
    'en' => [
        // Navigation
        'dashboard' => 'Dashboard',
        'products' => 'Products',
        'stock_management' => 'Stock Management',
        'sales' => 'Sales',
        'suppliers' => 'Suppliers',
        'reports_analytics' => 'Reports & Analytics',
        'sign_out' => 'Sign Out',
        'sign_in' => 'Sign In',
        
        // Dashboard
        'business_dashboard' => 'Business Dashboard',
        'welcome_message' => 'Welcome back! Here\'s what\'s happening with your business today.',
        'total_products' => 'Total Products',
        'active_inventory' => 'Active Inventory',
        'todays_sales' => 'Today\'s Sales',
        'sales_count' => 'Sales Count',
        'low_stock_alert' => 'Low Stock Alert',
        'items_below_10' => 'Items Below 10',
        'monthly_revenue' => 'Monthly Revenue',
        'this_month' => 'This Month',
        'revenue' => 'Revenue',
        'new_sale' => 'New Sale',
        'add_product' => 'Add Product',
        'add_stock' => 'Add Stock',
        'add_supplier' => 'Add Supplier',
        'view_reports' => 'View Reports',
        'sales_overview' => 'Sales Overview (Last 7 Days)',
        'view_details' => 'View Details',
        'quick_stats' => 'Quick Stats',
        'todays_orders' => 'Today\'s Orders',
        'total_products_stat' => 'Total Products',
        'low_stock_items' => 'Low Stock Items',
        'detailed_reports' => 'Detailed Reports',
        'recent_sales_activity' => 'Recent Sales Activity',
        'view_all_sales' => 'View All Sales',
        'product' => 'Product',
        'quantity' => 'Quantity',
        'total_amount' => 'Total Amount',
        'date_time' => 'Date & Time',
        'payment_method' => 'Payment Method',
        'no_sales_recorded' => 'No sales recorded yet',
        'start_first_sale' => 'Start by making your first sale!',
        
        // Common
        'system_online' => 'System Online',
        'system_offline' => 'System Offline',
        'loading' => 'Loading...',
        'save' => 'Save',
        'cancel' => 'Cancel',
        'close' => 'Close',
        'submit' => 'Submit',
        'search' => 'Search',
        'filter' => 'Filter',
        'export' => 'Export',
        'print' => 'Print',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'view' => 'View',
        'add' => 'Add',
        'update' => 'Update',
        'create' => 'Create',
        'manage' => 'Manage',
        'settings' => 'Settings',
        'profile' => 'Profile',
        'help' => 'Help',
        'about' => 'About',
        'contact' => 'Contact',
        'home' => 'Home',
        'back' => 'Back',
        'next' => 'Next',
        'previous' => 'Previous',
        'first' => 'First',
        'last' => 'Last',
        'all' => 'All',
        'none' => 'None',
        'yes' => 'Yes',
        'no' => 'No',
        'ok' => 'OK',
        'confirm' => 'Confirm',
        'warning' => 'Warning',
        'error' => 'Error',
        'success' => 'Success',
        'info' => 'Information',
        'notice' => 'Notice',
        'required' => 'Required',
        'optional' => 'Optional',
        'select' => 'Select',
        'choose' => 'Choose',
        'upload' => 'Upload',
        'download' => 'Download',
        'refresh' => 'Refresh',
        'reset' => 'Reset',
        'clear' => 'Clear',
        
        // Footer
        'all_rights_reserved' => 'All rights reserved',
        'built_with_love' => 'Built with ❤️ for jersey enthusiasts worldwide',
        'version' => 'Version',
        'management_system' => 'Management System',
        'super_sub_jersey_store' => 'Super Sub Jersey Store',
        
        // Language
        'language' => 'Language',
        'english' => 'English',
        'swahili' => 'Swahili',
        'switch_to_english' => 'Switch to English',
        'switch_to_swahili' => 'Switch to Swahili',
        'language_switched' => 'Language switched successfully',
        
        // Forms
        'name' => 'Name',
        'description' => 'Description',
        'price' => 'Price',
        'stock' => 'Stock',
        'category' => 'Category',
        'brand' => 'Brand',
        'size' => 'Size',
        'color' => 'Color',
        'status' => 'Status',
        'date' => 'Date',
        'time' => 'Time',
        'email' => 'Email',
        'phone' => 'Phone',
        'address' => 'Address',
        'notes' => 'Notes',
        'comments' => 'Comments',
        'tags' => 'Tags',
        'image' => 'Image',
        'file' => 'File',
        'url' => 'URL',
        'link' => 'Link',
        'title' => 'Title',
        'content' => 'Content',
        'message' => 'Message',
        'subject' => 'Subject',
        'recipient' => 'Recipient',
        'sender' => 'Sender',
        'type' => 'Type',
        'format' => 'Format',
        'layout' => 'Layout',
        'theme' => 'Theme',
        'style' => 'Style',
        'color_scheme' => 'Color Scheme',
        'font' => 'Font',
        'size_dimension' => 'Size',
        'width' => 'Width',
        'height' => 'Height',
        'length' => 'Length',
        'weight' => 'Weight',
        'units' => 'Units',
        'currency' => 'Currency',
        'amount' => 'Amount',
        'total' => 'Total',
        'subtotal' => 'Subtotal',
        'tax' => 'Tax',
        'discount' => 'Discount',
        'shipping' => 'Shipping',
        'handling' => 'Handling',
        'fees' => 'Fees',
        'charges' => 'Charges',
        'balance' => 'Balance',
        'due' => 'Due',
        'paid' => 'Paid',
        'pending' => 'Pending',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
        'partial' => 'Partial',
        'full' => 'Full',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'enabled' => 'Enabled',
        'disabled' => 'Disabled',
        'public' => 'Public',
        'private' => 'Private',
        'draft' => 'Draft',
        'published' => 'Published',
        'archived' => 'Archived',
        'featured' => 'Featured',
        'popular' => 'Popular',
        'new' => 'New',
        'old' => 'Old',
        'recent' => 'Recent',
        'latest' => 'Latest',
        'oldest' => 'Oldest',
        'updated' => 'Updated',
        'created' => 'Created',
        'modified' => 'Modified',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'imported' => 'Imported',
        'exported' => 'Exported',
        'synchronized' => 'Synchronized',
        'backed_up' => 'Backed Up',
        'optimized' => 'Optimized',
        'compressed' => 'Compressed',
        'encrypted' => 'Encrypted',
        'secured' => 'Secured',
        'verified' => 'Verified',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'reviewed' => 'Reviewed',
        'processed' => 'Processed',
        'queued' => 'Queued',
        'scheduled' => 'Scheduled',
        'delivered' => 'Delivered',
        'shipped' => 'Shipped',
        'returned' => 'Returned',
        'exchanged' => 'Exchanged'
    ],
    
    'sw' => [
        // Navigation
        'dashboard' => 'Dashibodi',
        'products' => 'Bidhaa',
        'stock_management' => 'Usimamizi wa Hisa',
        'sales' => 'Mauzo',
        'suppliers' => 'Wasambazaji',
        'reports_analytics' => 'Ripoti na Uchambuzi',
        'sign_out' => 'Toka',
        'sign_in' => 'Ingia',
        
        // Dashboard
        'business_dashboard' => 'Dashibodi ya Biashara',
        'welcome_message' => 'Karibu tena! Hapa kuna kinachoendelea na biashara yako leo.',
        'total_products' => 'Jumla ya Bidhaa',
        'active_inventory' => 'Hesabu Hai',
        'todays_sales' => 'Mauzo ya Leo',
        'sales_count' => 'Idadi ya Mauzo',
        'low_stock_alert' => 'Onyo la Hisa Ndogo',
        'items_below_10' => 'Vitu Chini ya 10',
        'monthly_revenue' => 'Mapato ya Mwezi',
        'this_month' => 'Mwezi Huu',
        'revenue' => 'Mapato',
        'new_sale' => 'Mauzo Mapya',
        'add_product' => 'Ongeza Bidhaa',
        'add_stock' => 'Ongeza Hisa',
        'add_supplier' => 'Ongeza Msambazaji',
        'view_reports' => 'Angalia Ripoti',
        'sales_overview' => 'Muhtasari wa Mauzo (Siku 7 za Mwisho)',
        'view_details' => 'Angalia Maelezo',
        'quick_stats' => 'Takwimu za Haraka',
        'todays_orders' => 'Maagizo ya Leo',
        'total_products_stat' => 'Jumla ya Bidhaa',
        'low_stock_items' => 'Vitu vya Hisa Ndogo',
        'detailed_reports' => 'Ripoti za Kina',
        'recent_sales_activity' => 'Shughuli za Mauzo za Hivi Karibuni',
        'view_all_sales' => 'Angalia Mauzo Yote',
        'product' => 'Bidhaa',
        'quantity' => 'Kiasi',
        'total_amount' => 'Jumla ya Kiasi',
        'date_time' => 'Tarehe na Wakati',
        'payment_method' => 'Njia ya Malipo',
        'no_sales_recorded' => 'Hakuna mauzo yaliyorekodiwa bado',
        'start_first_sale' => 'Anza kwa kufanya mauzo yako ya kwanza!',
        
        // Common
        'system_online' => 'Mfumo Unaendesha',
        'system_offline' => 'Mfumo Haujaendesha',
        'loading' => 'Inapakia...',
        'save' => 'Hifadhi',
        'cancel' => 'Ghairi',
        'close' => 'Funga',
        'submit' => 'Wasilisha',
        'search' => 'Tafuta',
        'filter' => 'Chuja',
        'export' => 'Hamisha',
        'print' => 'Chapisha',
        'edit' => 'Hariri',
        'delete' => 'Futa',
        'view' => 'Angalia',
        'add' => 'Ongeza',
        'update' => 'Sasisha',
        'create' => 'Unda',
        'manage' => 'Simamia',
        'settings' => 'Mipangilio',
        'profile' => 'Wasifu',
        'help' => 'Msaada',
        'about' => 'Kuhusu',
        'contact' => 'Mawasiliano',
        'home' => 'Nyumbani',
        'back' => 'Rudi',
        'next' => 'Ijayo',
        'previous' => 'Iliyopita',
        'first' => 'Kwanza',
        'last' => 'Mwisho',
        'all' => 'Yote',
        'none' => 'Hamna',
        'yes' => 'Ndiyo',
        'no' => 'Hapana',
        'ok' => 'Sawa',
        'confirm' => 'Thibitisha',
        'warning' => 'Onyo',
        'error' => 'Kosa',
        'success' => 'Mafanikio',
        'info' => 'Taarifa',
        'notice' => 'Notisi',
        'required' => 'Inahitajika',
        'optional' => 'Si Lazima',
        'select' => 'Chagua',
        'choose' => 'Teua',
        'upload' => 'Pakia',
        'download' => 'Pakua',
        'refresh' => 'Onyesha Upya',
        'reset' => 'Weka Upya',
        'clear' => 'Safisha',
        
        // Footer
        'all_rights_reserved' => 'Haki zote zimehifadhiwa',
        'built_with_love' => 'Imejengwa kwa ❤️ kwa wapenzi wa jerzi duniani kote',
        'version' => 'Toleo',
        'management_system' => 'Mfumo wa Usimamizi',
        'super_sub_jersey_store' => 'Duka la Jerzi Super Sub',
        
        // Language
        'language' => 'Lugha',
        'english' => 'Kiingereza',
        'swahili' => 'Kiswahili',
        'switch_to_english' => 'Badili kwenda Kiingereza',
        'switch_to_swahili' => 'Badili kwenda Kiswahili',
        'language_switched' => 'Lugha imebadilishwa kikamilifu',
        
        // Forms
        'name' => 'Jina',
        'description' => 'Maelezo',
        'price' => 'Bei',
        'stock' => 'Hisa',
        'category' => 'Kundi',
        'brand' => 'Chapa',
        'size' => 'Ukubwa',
        'color' => 'Rangi',
        'status' => 'Hali',
        'date' => 'Tarehe',
        'time' => 'Wakati',
        'email' => 'Barua Pepe',
        'phone' => 'Simu',
        'address' => 'Anwani',
        'notes' => 'Maelezo',
        'comments' => 'Maoni',
        'tags' => 'Lebo',
        'image' => 'Picha',
        'file' => 'Faili',
        'url' => 'URL',
        'link' => 'Kiunga',
        'title' => 'Kichwa',
        'content' => 'Maudhui',
        'message' => 'Ujumbe',
        'subject' => 'Mada',
        'recipient' => 'Mpokeaji',
        'sender' => 'Mtumaji',
        'type' => 'Aina',
        'format' => 'Muundo',
        'layout' => 'Mpangilio',
        'theme' => 'Mandhari',
        'style' => 'Mtindo',
        'color_scheme' => 'Mpangilio wa Rangi',
        'font' => 'Fonti',
        'size_dimension' => 'Ukubwa',
        'width' => 'Upana',
        'height' => 'Urefu',
        'length' => 'Urefu',
        'weight' => 'Uzito',
        'units' => 'Vipimo',
        'currency' => 'Sarafu',
        'amount' => 'Kiasi',
        'total' => 'Jumla',
        'subtotal' => 'Kiasi kidogo',
        'tax' => 'Kodi',
        'discount' => 'Punguzo',
        'shipping' => 'Usafirishaji',
        'handling' => 'Kushughulikia',
        'fees' => 'Ada',
        'charges' => 'Malipo',
        'balance' => 'Salio',
        'due' => 'Inayostahili',
        'paid' => 'Imelipwa',
        'pending' => 'Inasubiri',
        'completed' => 'Imekamilika',
        'cancelled' => 'Imeghairiwa',
        'refunded' => 'Imerudishiwa',
        'partial' => 'Sehemu',
        'full' => 'Kamili',
        'active' => 'Hai',
        'inactive' => 'Haijafanya kazi',
        'enabled' => 'Imewezeshwa',
        'disabled' => 'Imezimwa',
        'public' => 'Umma',
        'private' => 'Binafsi',
        'draft' => 'Rasimu',
        'published' => 'Imechapishwa',
        'archived' => 'Imehifadhiwa',
        'featured' => 'Imeonekana',
        'popular' => 'Maarufu',
        'new' => 'Mpya',
        'old' => 'Ya zamani',
        'recent' => 'Ya hivi karibuni',
        'latest' => 'Ya mwisho',
        'oldest' => 'Ya zamani zaidi',
        'updated' => 'Imesasishwa',
        'created' => 'Imeundwa',
        'modified' => 'Imerekebishwa',
        'deleted' => 'Imefutwa',
        'restored' => 'Imerejeshwa',
        'imported' => 'Imeletwa',
        'exported' => 'Imetolewa',
        'synchronized' => 'Imelandanishwa',
        'backed_up' => 'Imehifadhiwa',
        'optimized' => 'Imeboreshwa',
        'compressed' => 'Imefinyangiwa',
        'encrypted' => 'Imefichwa',
        'secured' => 'Imehifadhiwa',
        'verified' => 'Imethibitishwa',
        'approved' => 'Imeidhinishwa',
        'rejected' => 'Imekataliwa',
        'reviewed' => 'Imepitishwa',
        'processed' => 'Imechakatwa',
        'queued' => 'Imewekwa foleni',
        'scheduled' => 'Imepangwa',
        'delivered' => 'Imefikishwa',
        'shipped' => 'Imetumwa',
        'returned' => 'Imerudishwa',
        'exchanged' => 'Imebadilishwa'
    ]
];

/**
 * Get translation for a key
 * @param string $key The translation key
 * @param string $default Default text if translation not found
 * @return string Translated text
 */
function t($key, $default = '') {
    global $translations, $current_language;
    
    if (isset($translations[$current_language][$key])) {
        return $translations[$current_language][$key];
    }
    
    // Fallback to English if translation not found
    if ($current_language !== 'en' && isset($translations['en'][$key])) {
        return $translations['en'][$key];
    }
    
    // Return default or the key itself if no translation found
    return !empty($default) ? $default : ucfirst(str_replace('_', ' ', $key));
}

/**
 * Get current language code
 * @return string Current language code (en or sw)
 */
function getCurrentLanguage() {
    global $current_language;
    return $current_language;
}

/**
 * Get language name
 * @param string $code Language code
 * @return string Language name
 */
function getLanguageName($code) {
    $names = [
        'en' => 'English',
        'sw' => 'Kiswahili'
    ];
    
    return isset($names[$code]) ? $names[$code] : $code;
}

/**
 * Generate language switch URL
 * @param string $lang Language code to switch to
 * @return string URL with language parameter
 */
function getLanguageSwitchUrl($lang) {
    $current_url = $_SERVER['REQUEST_URI'];
    $separator = strpos($current_url, '?') !== false ? '&' : '?';
    return $current_url . $separator . 'lang=' . $lang;
}

/**
 * Check if current language is RTL
 * @return bool True if RTL language
 */
function isRTL() {
    global $current_language;
    // Add RTL language codes here if needed in future
    $rtl_languages = [];
    return in_array($current_language, $rtl_languages);
}
?>