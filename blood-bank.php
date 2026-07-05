<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare - Emergency Blood Request Portal</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f5f6fa; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: 20px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { color: #c0392b; text-align: center; margin-bottom: 25px; }
        .stock-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 30px; }
        .blood-card { background: #fff1f1; border: 2px solid #ffcccc; padding: 12px; text-align: center; border-radius: 8px; }
        .blood-type { font-size: 22px; font-weight: bold; color: #c0392b; }
        .count { font-size: 14px; color: #555; font-weight: 600; }
        
        /* Form Styling */
        .request-form { background: #fdfdfd; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .form-title { color: #2c3e50; font-size: 18px; margin-bottom: 15px; border-bottom: 2px solid #c0392b; padding-bottom: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #4a5568; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 15px; box-sizing: border-box; }
        .btn { background: #c0392b; color: white; padding: 12px; border: none; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #a82c21; }
        
        /* Output Receipt Box */
        .receipt-box { background: #fff; border: 2px dashed #2c3e50; padding: 20px; border-radius: 8px; margin-top: 25px; }
        .receipt-header { text-align: center; color: #c0392b; margin-bottom: 15px; font-weight: bold; font-size: 20px; }
        .receipt-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #edf2f7; }
        .alert { padding: 12px; border-radius: 6px; text-align: center; font-weight: bold; margin-bottom: 15px; }
        .success { background-color: #d4edda; color: #155724; }
        .danger { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h1>🩸 LifeLine Blood Bank Stock</h1>

    <?php
    // Hardcoded Blood Stock Data
    $blood_stock = array(
        "A+"  => 12, "A-"  => 2, "B+"  => 18, "B-"  => 0,
        "O+"  => 25, "O-"  => 1, "AB+" => 8,  "AB-" => 0
    );

    // Visual Counters display panel
    echo '<div class="stock-grid">';
    foreach ($blood_stock as $group => $bottles) {
        echo '<div class="blood-card">';
        echo '<div class="blood-type">' . $group . '</div>';
        if ($bottles == 0) {
            echo '<div class="count" style="color: red;">Empty</div>';
        } else {
            echo '<div class="count">' . $bottles . ' Bags</div>';
        }
        echo '</div>';
    }
    echo '</div>';
    ?>

    <form action="" method="POST" class="request-form">
        <div class="form-title">Enter Patient Emergency Details</div>
        
        <div class="form-group">
            <label>Patient Full Name:</label>
            <input type="text" name="patient_name" placeholder="E.g., Ramesh Kumar" required>
        </div>

        <div class="form-group">
            <label>Hospital Name / Location:</label>
            <input type="text" name="hospital_name" placeholder="E.g., City Government Hospital" required>
        </div>

        <div class="form-group">
            <label>Contact Mobile Number:</label>
            <input type="tel" name="contact_no" placeholder="E.g., 9876543210" required>
        </div>

        <div class="form-group">
            <label>Required Blood Group:</label>
            <select name="requested_blood">
                <option value="A+">A+ (Positive)</option>
                <option value="A-">A- (Negative)</option>
                <option value="B+">B+ (Positive)</option>
                <option value="B-">B- (Negative)</option>
                <option value="O+">O+ (Positive)</option>
                <option value="O-">O- (Negative)</option>
                <option value="AB+">AB+ (Positive)</option>
                <option value="AB-">AB- (Negative)</option>
            </select>
        </div>

        <button type="submit" name="submit_request" class="btn">Check Stock & Register Patient</button>
    </form>

    <?php
    // Check if the form is submitted
    if (isset($_POST['submit_request'])) {
        // Form field data-va PHP string variables-la vanguroom
        $p_name    = htmlspecialchars($_POST['patient_name']);
        $h_name    = htmlspecialchars($_POST['hospital_name']);
        $phone     = htmlspecialchars($_POST['contact_no']);
        $b_group   = $_POST['requested_blood'];

        $stock_available = $blood_stock[$b_group];
        
        echo '<div class="receipt-box">';
        
        // Stock conditional check logic
        if ($stock_available > 0) {
            echo "<div class='alert success'>✓ EMERGENCY REQUEST STATUS: BLOOD AVAILABLE</div>";
            $status_text = "Approved for Dispatch (1 Bag)";
        } else {
            echo "<div class='alert danger'>❌ EMERGENCY REQUEST STATUS: OUT OF STOCK</div>";
            $status_text = "Pending / Waiting for Urgent Donor";
        }

        // Patient Summary Data-va dynamic-a print panrom
        echo '<div class="receipt-header">🚑 Live Patient Request Summary</div>';
        echo '<div class="receipt-row"><span><strong>Patient Name:</strong></span> <span>' . $p_name . '</span></div>';
        echo '<div class="receipt-row"><span><strong>Hospital:</strong></span> <span>' . $h_name . '</span></div>';
        echo '<div class="receipt-row"><span><strong>Contact No:</strong></span> <span>' . $phone . '</span></div>';
        echo '<div class="receipt-row"><span><strong>Requested Group:</strong></span> <span style="color:#c0392b; font-weight:bold;">' . $b_group . '</span></div>';
        echo '<div class="receipt-row"><span><strong>Available Bags:</strong></span> <span>' . $stock_available . ' Bags left</span></div>';
        echo '<div class="receipt-row" style="border-top:1px solid #333; padding-top:10px; margin-top:10px;">';
        echo '<span><strong>Action Status:</strong></span> <span style="font-weight:bold; color:'.($stock_available > 0 ? "green" : "red").';">' . $status_text . '</span>';
        echo '</div>';
        
        echo '</div>';
    }
    ?>
</div>

</body>
</html>