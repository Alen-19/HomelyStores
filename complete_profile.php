<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!isLoggedIn() || isAdmin()) {
    header('Location: index.php');
    exit;
}

// Get user's current profile data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $phone = trim($_POST['phone']);
    $street_address = trim($_POST['street_address']);
    $city = trim($_POST['city']);
    $district = trim($_POST['district']);
    $state = trim($_POST['state']);
    $country = 'India'; // Fixed to India
    $pincode = trim($_POST['pincode']);

    // Validation
    if (empty($phone) || !preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Please enter a valid 10-digit phone number";
    }

    if (empty($street_address)) {
        $errors[] = "Street address is required";
    }

    if (empty($city)) {
        $errors[] = "City is required";
    }

    if (empty($district)) {
        $errors[] = "District is required";
    }

    if (empty($state)) {
        $errors[] = "State is required";
    }

    if (empty($pincode) || !preg_match('/^[0-9]{6}$/', $pincode)) {
        $errors[] = "Please enter a valid 6-digit pincode";
    } else {
        // Validate pincode from JSON file
        $pincodes_json = file_get_contents('pincode.json');
        $pincodes_data = json_decode($pincodes_json, true);
        
        if (!in_array((int)$pincode, $pincodes_data['pincodes'])) {
            $errors[] = "Invalid pincode. Please enter a valid Indian pincode.";
        }
    }

    // Validate state and district from JSON
    if (!empty($state) && !empty($district)) {
        $states_json = file_get_contents('india-states-districts.json');
        $states_data = json_decode($states_json, true);
        
        if (!isset($states_data[$state])) {
            $errors[] = "Invalid state selected";
        } elseif (!in_array($district, $states_data[$state])) {
            $errors[] = "Invalid district for the selected state";
        }
    }

    if (empty($errors)) {
        // Update user profile
        $query = "UPDATE users SET 
                  phone = ?, 
                  street_address = ?, 
                  city = ?, 
                  district = ?, 
                  state = ?, 
                  country = ?, 
                  pincode = ?,
                  profile_completed = TRUE
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssssi", 
            $phone, $street_address, $city, $district, $state, $country, $pincode, $_SESSION['user_id']
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Profile updated successfully! You can now place orders.";
            
            // Redirect to products page after 2 seconds
            header("refresh:2;url=products.php");
        } else {
            $errors[] = "Error updating profile. Please try again.";
        }
    }
}
?>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <i class="fas fa-user-circle"></i>
            <?php if ($user['profile_completed']): ?>
                <h1>Your Profile</h1>
                <p>View and update your profile information</p>
            <?php else: ?>
                <h1>Complete Your Profile</h1>
                <p>Please complete your profile to start placing orders</p>
            <?php endif; ?>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <?php foreach ($errors as $error): ?>
                    <p><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="profile-form" id="profileForm">
            <div class="form-section">
                <h3><i class="fas fa-phone"></i> Contact Information</h3>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           placeholder="10-digit mobile number"
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                           pattern="[0-9]{10}"
                           maxlength="10"
                           required>
                    <small>Enter 10-digit mobile number without spaces</small>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-map-marker-alt"></i> Address Details</h3>
                
                <div class="form-group">
                    <label for="street_address">Street Address / House Name *</label>
                    <textarea id="street_address" 
                              name="street_address" 
                              rows="3" 
                              placeholder="Enter your complete street address"
                              required><?php echo htmlspecialchars($user['street_address'] ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <input type="text" 
                               id="country" 
                               name="country" 
                               value="India" 
                               readonly>
                    </div>

                    <div class="form-group">
                        <label for="state">State *</label>
                        <select id="state" name="state" required>
                            <option value="">Select State</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="district">District *</label>
                        <select id="district" name="district" required>
                            <option value="">Select State First</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" 
                               id="city" 
                               name="city" 
                               placeholder="Enter city name"
                               value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="pincode">Pincode *</label>
                    <input type="text" 
                           id="pincode" 
                           name="pincode" 
                           placeholder="6-digit pincode"
                           value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>"
                           pattern="[0-9]{6}"
                           maxlength="6"
                           required>
                    <small id="pincodeValidation"></small>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Profile
                </button>
                <a href="products.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.profile-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.profile-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    overflow: hidden;
}

.profile-header {
    background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
    color: white;
    text-align: center;
    padding: 2rem;
}

.profile-header i {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.profile-header h1 {
    margin: 0;
    font-size: 2rem;
}

.profile-header p {
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
}

.profile-form {
    padding: 2rem;
}

.form-section {
    margin-bottom: 2rem;
}

.form-section h3 {
    color: #8B4513;
    margin-bottom: 1.5rem;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 0.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #8B4513;
}

.form-group input[readonly] {
    background-color: #f5f5f5;
    cursor: not-allowed;
}

.form-group small {
    display: block;
    margin-top: 0.25rem;
    color: #666;
    font-size: 0.875rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #f0f0f0;
}

.error-messages {
    background: #f8d7da;
    color: #721c24;
    padding: 1rem;
    margin: 1rem 2rem;
    border-radius: 8px;
    border-left: 4px solid #dc3545;
}

.error-messages p {
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 1rem;
    margin: 1rem 2rem;
    border-radius: 8px;
    border-left: 4px solid #28a745;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

#pincodeValidation.valid {
    color: green;
}

#pincodeValidation.invalid {
    color: red;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }
}
</style>

<script>
// Load states and districts data
let statesData = {};
let pincodesData = [];

// Load JSON files
fetch('/HomelyStores/india-states-districts.json')
    .then(response => response.json())
    .then(data => {
        statesData = data;
        populateStates();
    });

fetch('/HomelyStores/pincode.json')
    .then(response => response.json())
    .then(data => {
        pincodesData = data.pincodes;
    });

function populateStates() {
    const stateSelect = document.getElementById('state');
    const savedState = '<?php echo htmlspecialchars($user['state'] ?? ''); ?>';
    
    for (let state in statesData) {
        const option = document.createElement('option');
        option.value = state;
        option.textContent = state;
        if (state === savedState) {
            option.selected = true;
        }
        stateSelect.appendChild(option);
    }
    
    // If state is already selected, populate districts
    if (savedState) {
        populateDistricts(savedState);
    }
}

function populateDistricts(state) {
    const districtSelect = document.getElementById('district');
    const savedDistrict = '<?php echo htmlspecialchars($user['district'] ?? ''); ?>';
    
    districtSelect.innerHTML = '<option value="">Select District</option>';
    
    if (state && statesData[state]) {
        statesData[state].forEach(district => {
            const option = document.createElement('option');
            option.value = district;
            option.textContent = district;
            if (district === savedDistrict) {
                option.selected = true;
            }
            districtSelect.appendChild(option);
        });
    }
}

// Event listener for state change
document.getElementById('state').addEventListener('change', function() {
    populateDistricts(this.value);
});

// Validate pincode
document.getElementById('pincode').addEventListener('input', function() {
    const pincode = this.value;
    const validationMsg = document.getElementById('pincodeValidation');
    
    if (pincode.length === 6) {
        const pincodeInt = parseInt(pincode);
        if (pincodesData.includes(pincodeInt)) {
            validationMsg.textContent = '✓ Valid pincode';
            validationMsg.className = 'valid';
        } else {
            validationMsg.textContent = '✗ Invalid pincode';
            validationMsg.className = 'invalid';
        }
    } else {
        validationMsg.textContent = '';
        validationMsg.className = '';
    }
});

// Phone number validation
document.getElementById('phone').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<?php require_once 'includes/footer.php'; ?>
