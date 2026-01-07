# eSewa Integration Guide - Getting Actual Credentials

## 🏦 How to Get eSewa Merchant Account

### Step 1: Business Registration Requirements
**You need a registered business in Nepal:**
- Company Registration Certificate
- PAN (Permanent Account Number)
- VAT Registration (if applicable)
- Business Bank Account

### Step 2: Apply for eSewa Merchant Account

#### Option A: Online Application
1. **Visit:** https://merchant.esewa.com.np/
2. **Click:** "Apply for Merchant Account"
3. **Fill Application Form** with:
   - Business Details
   - Contact Information
   - Bank Account Details
   - Business Type (E-commerce)

#### Option B: Visit eSewa Office
**eSewa Head Office:**
- **Address:** Kamalpokhari, Kathmandu, Nepal
- **Phone:** +977-1-4444121
- **Email:** merchant@esewa.com.np

### Step 3: Required Documents
```
✅ Business Registration Certificate
✅ PAN Certificate
✅ VAT Registration (if applicable)
✅ Bank Account Details
✅ Citizenship/Passport of Business Owner
✅ Business Plan/Website Details
✅ Sample Products/Services Information
```

### Step 4: Application Process
1. **Submit Application** → Online or Physical
2. **Document Verification** → 3-5 business days
3. **Site Inspection** → For larger businesses
4. **Approval** → 7-15 business days
5. **Merchant Code Issued** → Integration can begin

## 💳 eSewa Integration Credentials

### What You'll Receive:
```php
// Production Credentials
MERCHANT_CODE: "Your_Unique_Merchant_Code"
SECRET_KEY: "Your_Secret_Key"
SERVICE_URL: "https://esewa.com.np/epay/main"
VERIFICATION_URL: "https://esewa.com.np/epay/transrec"
```

### Test Credentials (For Development):
```php
// Test Environment
MERCHANT_CODE: "EPAYTEST"
SERVICE_URL: "https://uat.esewa.com.np/epay/main"
VERIFICATION_URL: "https://uat.esewa.com.np/epay/transrec"
```

## 🔧 Integration Steps After Getting Credentials

### 1. Update Configuration File
```php
// esewa_config.php
define('ESEWA_MERCHANT_CODE', 'YOUR_ACTUAL_MERCHANT_CODE');
define('ESEWA_SERVICE_URL', 'https://esewa.com.np/epay/main');
define('ESEWA_VERIFICATION_URL', 'https://esewa.com.np/epay/transrec');
```

### 2. Update Success Page Verification
```php
// Replace mock verification with actual API call
$verification_url = "https://esewa.com.np/epay/transrec";
$data = [
    'amt' => $amt,
    'scd' => ESEWA_MERCHANT_CODE,
    'rid' => $refId,
    'pid' => $oid
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $verification_url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);
```

## 💰 eSewa Fee Structure

### Transaction Fees:
- **E-commerce:** 1.5% - 2.5% per transaction
- **Minimum Fee:** Rs. 10 per transaction
- **Setup Fee:** Usually waived for e-commerce
- **Monthly Fee:** Rs. 500 - 1000 (varies)

### Payment Settlement:
- **Settlement Period:** T+1 to T+3 days
- **Settlement Account:** Your business bank account
- **Minimum Settlement:** Rs. 1000

## 📋 Alternative Options

### If You Can't Get eSewa Merchant Account:

#### 1. **Use Payment Aggregators:**
- **IME Pay Business**
- **Khalti Merchant**
- **ConnectIPS**

#### 2. **Partner with Existing Merchants:**
- Find a registered business to partner with
- Use their merchant account with revenue sharing

#### 3. **Start with Cash on Delivery:**
- Begin with COD only
- Apply for merchant account as business grows

## 🚀 Quick Start for Testing

### For Development/Testing:
1. **Use Mock System** (current setup)
2. **Test with eSewa Personal Account**
3. **Apply for merchant account in parallel**

### Contact Information:
- **Website:** https://esewa.com.np/
- **Merchant Portal:** https://merchant.esewa.com.np/
- **Support Email:** merchant@esewa.com.np
- **Phone:** +977-1-4444121

## 📝 Important Notes:

⚠️ **Business Registration Required:** You must have a registered business in Nepal
⚠️ **Processing Time:** 7-15 business days for approval
⚠️ **Documentation:** Keep all business documents ready
⚠️ **Bank Account:** Must have a business bank account in Nepal

## 🔄 Migration from Mock to Production:

1. **Get Merchant Credentials**
2. **Update Configuration Files**
3. **Replace Mock URLs**
4. **Test in Staging Environment**
5. **Deploy to Production**
6. **Monitor Transactions**

Your current mock system allows you to develop and test the complete payment flow while waiting for actual eSewa approval!