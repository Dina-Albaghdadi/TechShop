<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>TechShop - اختيار وسيلة الدفع</title>
<style>
/*  الألوان والتنسيقات  */
:root { --navy: #001f3f; --gold: #fbc02d; --bg: #f4f7f6; }
body { font-family: 'Segoe UI', Tahoma; background: var(--bg); padding: 20px; }
.payment-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

/* تنسيق خيارات الدفع  */
.card-option { border: 2px solid #ddd; padding: 15px; border-radius: 10px; margin-bottom: 15px; cursor: pointer; display: flex; align-items: center; gap: 15px; }
.card-option input { transform: scale(1.5); }
.btn-pay { background: var(--navy); color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
.btn-pay:hover { background: #003366; }
</style>
</head>
<body>
<div class="payment-container">
    <h2 style="text-align: center; color: var(--navy);">اختيار وسيلة الدفع 💳</h2>
    
    <form action="checkout.php" method="POST">
        <!-- خيارات البطاقات  -->
        <div class="card-option">
            <input type="radio" name="payment_method" value="visa" required checked>
            <span>Visa Card</span>
        </div>
        <div class="card-option">
            <input type="radio" name="payment_method" value="mastercard">
            <span>MasterCard</span>
        </div>

        <div style="margin-top: 20px;">
            <label>رقم البطاقة (محاكاة):</label>
            <!-- 
                حقل الإدخال:.
               1. إضافة pattern للتحقق من الصيغة (4 أرقام ثم مسافة، مكررة 4 مرات).
               2. إضافة رسالة خطأ مخصصة "invalid number" عند الإدخال الخاطئ.
            -->
            <input type="text" 
                   name="card_number"
                   placeholder="xxxx xxxx xxxx xxxx" 
                   pattern="\d{4} \d{4} \d{4} \d{4}" 
                   title="الرجاء إدخال 16 رقمًا بالصيغة المطلوبة (xxxx xxxx xxxx xxxx)"
                   oninvalid="this.setCustomValidity('invalid number')" 
                   oninput="this.setCustomValidity('')"
                   class="form-control" 
                   style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:5px;" 
                   required>
        </div>

        <p style="font-size: 0.8rem; color: #666; text-align: center;">🛡️ يتم معالجة بياناتك بشكل آمن ولا يتم تخزين أرقام الكروت.</p>
        <button type="submit" class="btn-pay">تأكيد الدفع والطلب</button>
    </form>
</div>
</body>
</html>