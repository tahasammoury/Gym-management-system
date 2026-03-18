<?php require "../layouts/header.php" ; ?> 

<?php 
// 1. Fetch all members
$qMembers = $conn->query("SELECT MEMBERID, FULLNAME, EMAIL FROM MEMBER ORDER BY FULLNAME ASC");
$allMembers = $qMembers->fetchAll(PDO::FETCH_OBJ);

// 2. Fetch all membership plans
$qPlans = $conn->query("SELECT TYPEID, TYPENAME, DURATIONDAYS FROM MEMBERSHIPTYPE ORDER BY TYPENAME ASC");
$allPlans = $qPlans->fetchAll(PDO::FETCH_OBJ);

if(isset($_POST['submit'])) {
    if(empty($_POST['member_id']) OR empty($_POST['plan_id'])) {
        $error_msg = "Please select both a member and a plan";
    } else {
        $member_id = $_POST['member_id'];
        $plan_id = $_POST['plan_id'];

        try {
            // Fetch Duration for the selected plan
            $qDuration = $conn->prepare("SELECT DURATIONDAYS FROM MEMBERSHIPTYPE WHERE TYPEID = :id");
            $qDuration->execute([':id' => $plan_id]);
            $planDetails = $qDuration->fetch(PDO::FETCH_OBJ);
            
            if ($planDetails) {
                $duration = $planDetails->DURATIONDAYS;

                // Manual ID Generation
                $id_query = $conn->query("SELECT ISNULL(MAX(SUBSID), 0) + 1 as next_id FROM SUBSCRIPTION");
                $id_row = $id_query->fetch(PDO::FETCH_OBJ);
                $next_id = $id_row->next_id;

                // Enable identity insert toggle just as a safeguard
                try { $conn->exec("SET IDENTITY_INSERT SUBSCRIPTION ON"); } catch (Exception $e) {}

                // Insert Subscription
                // Status 1 = Active
                $insertSub = $conn->prepare("INSERT INTO SUBSCRIPTION (SUBSID, MEMBERID, TYPEID, STARTDATE, ENDDATE, STATUS) 
                                             VALUES (:id, :member, :type, GETDATE(), DATEADD(day, CAST(:days AS INT), GETDATE()), 1)");
                $insertSub->execute([
                    ":id" => $next_id,
                    ":member" => $member_id,
                    ":type" => $plan_id,
                    ":days" => (int)$duration
                ]);

                try { $conn->exec("SET IDENTITY_INSERT SUBSCRIPTION OFF"); } catch (Exception $e) {}

                $success_msg = "Subscription assigned successfully!";
            } else {
                $error_msg = "Invalid plan selected.";
            }

        } catch (PDOException $e) {
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="card-body">
        <h2 class="mb-4">Assign Subscription</h2>
        
        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger" style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <?php if(isset($success_msg)): ?>
            <div class="alert alert-success" style="color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="assign-subscription.php">
            <div class="form-group mb-4">
                <label>Select Member</label>
                <select name="member_id" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- Choose a Member --</option>
                    <?php foreach($allMembers as $m) : ?>
                        <option value="<?php echo $m->MEMBERID; ?>">
                            <?php echo htmlspecialchars($m->FULLNAME); ?> (<?php echo htmlspecialchars($m->EMAIL); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mb-4">
                <label>Select Membership Plan</label>
                <select name="plan_id" class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- Choose a Plan --</option>
                    <?php foreach($allPlans as $p) : ?>
                        <option value="<?php echo $p->TYPEID; ?>">
                            <?php echo htmlspecialchars($p->TYPENAME); ?> (<?php echo $p->DURATIONDAYS; ?> Days)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100" style="padding: 12px; font-weight: bold;">Assign Plan to Member</button>
        </form>
    </div>
</div>

<?php require "../layouts/footer.php" ; ?> 
