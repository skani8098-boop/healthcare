<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare - OPD Billing & Token System</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f0f4f8; margin: 0; padding: 20px; }
        .wrapper { max-width: 650px; margin: 20px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h2 { color: #2980b9; text-align: center; margin-bottom: 25px; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #34495e; }
        input, select { width: 100%; padding: 12px; border: 1px solid #b2bec3; border-radius: 6px; font-size: 15px; box-sizing: border-box; }
        .checkbox-group { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 5px; }
        .checkbox-item { background: #f1f2f6; padding: 10px 15px; border-radius: 6px; display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .checkbox-item input { width: auto; }
        .btn { background: #2980b9; color: white; padding: 14px; border: none; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background: #227093; }
        
        /* Receipt Invoice Style */
        .invoice { background: #fafafa; border: 2px dashed #7f8c8d; padding: 25px; border-radius: 8px; margin-top: 30px; }
        .invoice-title { text-align: center; font-size: 22px; font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
        .invoice-subtitle { text-align: center; color: #7f8c8d; font-size: 14px; margin-bottom: 20px; }
        .inv-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .inv-total { display: flex; justify-content: space-between; padding: 15px 0; font-size: 18px; font-weight: bold; color: #27ae60; border-top: 2px solid #2c3e50; margin-top: 15px; }
        .badge { background: #e67e22; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

<div class="wrapper">
    <h2>🏥 MediCare OPD Token & Billing Portal</h2>

    <form action="" method="POST">
        <div class="form-group">
            <label>Patient Full Name:</label>
            <input type="text" name="patient_name" placeholder="Enter patient name" required>
        </div>

        <div class="form-group">
            <label>Consulting Doctor / Department:</label>
            <select name="doctor_dept" required>
                <option value="General Medicine|300">Dr. Vivek - General Medicine (₹300)</option>
                <option value="Pediatrics|400">Dr. Archana - Child Specialist (₹400)</option>
                <option value="Dermatology|500">Dr. Karthik - Skin Care (₹500)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Need Pharmacy Medicines? (Select if prescribed):</label>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" name="medicines[]" value="Paracetamol Syrup|60"> Paracetamol (₹60)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="medicines[]" value="Amoxicillin Antibiotic|180"> Antibiotic (₹180)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="medicines[]" value="Multi-Vitamin Tablets|120"> Vitamins (₹120)
                </label>
            </div>
        </div>

        <button type="submit" name="generate_bill" class="btn">Generate Outpatient Token & Bill</button>
    </form>

    <?php
    if (isset($_POST['generate_bill'])) {
        $p_name = htmlspecialchars($_POST['patient_name']);
        
        // Explode technique vachi text-aiyum price-aiyum thandhiya pirikirom
        $doctor_data = explode('|', $_POST['doctor_dept']);
        $dept_name = $doctor_data[0];
        $consultation_fee = intval($doctor_data[1]);

        // Token creation logic using random logic
        $live_token = "OPD-" . rand(100, 500);
        $total_bill = $consultation_fee; 
        
        echo '<div class="invoice">';
        echo '<div class="invoice-title">MEDICARE RECEPTIVE INVOICE</div>';
        echo '<div class="invoice-subtitle">Salem Central Branch • Live Token Status</div>';
        
        echo '<div class="inv-row"><span><strong>Patient Name:</strong></span> <span>' . $p_name . '</span></div>';
        echo '<div class="inv-row"><span><strong>Live OPD Token No:</strong></span> <span class="badge" style="background:#2980b9; font-size:14px;">' . $live_token . '</span></div>';
        echo '<div class="inv-row"><span><strong>Department Visited:</strong></span> <span>' . $dept_name . '</span></div>';
        echo '<div class="inv-row"><span>Consultation Fee:</span> <span>₹' . $consultation_fee . '</span></div>';

        // Checkbox items handle panra multi-array looping concept
        if (!empty($_POST['medicines'])) {
            echo '<div class="inv-row" style="background:#f9f9f9; font-weight:bold; padding-left:5px;">Prescribed Pharmacy Items:</div>';
            
            foreach ($_POST['medicines'] as $med_item) {
                $med_data = explode('|', $med_item);
                $med_name = $med_data[0];
                $med_price = intval($med_data[1]);
                
                $total_bill += $med_price; // Subtotal loop aggregation
                echo '<div class="inv-row" style="padding-left: 20px; color:#555;"><span>+ ' . $med_name . '</span> <span>₹' . $med_price . '</span></div>';
            }
        } else {
            echo '<div class="inv-row"><span>Pharmacy Medicines:</span> <span style="color:#aaa; font-style:italic;">None Prescribed</span></div>';
        }

        // Final Dynamic Total Output calculation
        echo '<div class="inv-total"><span>Grand Total Bill Amount:</span> <span>₹' . $total_bill . '</span></div>';
        echo '<p style="text-align:center; font-size:12px; color:#7f8c8d; margin-top:15px;">Generated on: ' . date("d-M-Y h:i A") . '</p>';
        echo '</div>';
    }
    ?>
</div>

</body>
</html>