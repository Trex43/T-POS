<?php
require_once('DBConnection.php');
require_once('Actions.php');

// Test save_user function for new user with password
$action = new Actions();

// Simulate POST data for new user
$_POST = array(
    'fullname' => 'Test User',
    'username' => 'testuser',
    'type' => '0',
    'password' => 'testpass123'
);

$result = json_decode($action->save_user(), true);
echo "New User Creation Test:\n";
echo "Status: " . $result['status'] . "\n";
echo "Message: " . $result['msg'] . "\n\n";

// Test update user with password change
$user_id = null;
if ($result['status'] == 'success') {
    // Get the user_id of the newly created user
    $conn = new DBConnection();
    $qry = $conn->query("SELECT user_id FROM user_list WHERE username = 'testuser'");
    $user = $qry->fetchArray();
    $user_id = $user['user_id'];

    // Simulate POST data for update
    $_POST = array(
        'id' => $user_id,
        'fullname' => 'Updated Test User',
        'username' => 'testuser',
        'type' => '1',
        'password' => 'newpass123'
    );

    $result2 = json_decode($action->save_user(), true);
    echo "User Update with Password Change Test:\n";
    echo "Status: " . $result2['status'] . "\n";
    echo "Message: " . $result2['msg'] . "\n\n";

    // Test update without password change
    $_POST = array(
        'id' => $user_id,
        'fullname' => 'Updated Test User 2',
        'username' => 'testuser',
        'type' => '0'
        // No password field
    );

    $result3 = json_decode($action->save_user(), true);
    echo "User Update without Password Change Test:\n";
    echo "Status: " . $result3['status'] . "\n";
    echo "Message: " . $result3['msg'] . "\n\n";

    // Test login with new password
    $_POST = array(
        'username' => 'testuser',
        'password' => 'newpass123'
    );

    $result4 = json_decode($action->login(), true);
    echo "Login Test with New Password:\n";
    echo "Status: " . $result4['status'] . "\n";
    echo "Message: " . $result4['msg'] . "\n\n";

    // Clean up - delete test user
    $_POST = array('id' => $user_id);
    $action->delete_user();
    echo "Test user cleaned up.\n";
} else {
    echo "Failed to create test user, skipping further tests.\n";
}
?>
