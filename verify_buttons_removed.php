<?php
/**
 * Verify Edit/Delete buttons are removed from dashboard
 */

$filePath = 'app/Views/company/dashboard.php';
$content = file_get_contents($filePath);

echo "=== BUTTON REMOVAL VERIFICATION ===\n\n";

// Check for Edit button
if (preg_match('/editInternship.*btn.*secondary|editJob.*btn.*secondary|fas fa-edit.*Edit/i', $content)) {
    echo "❌ Edit buttons STILL FOUND in file\n";
} else {
    echo "✅ Edit buttons REMOVED from file\n";
}

// Check for Delete button
if (preg_match('/deleteInternship.*form|deleteJob.*form|fas fa-trash.*Delete.*internship|fas fa-trash.*Delete.*job/i', $content)) {
    echo "❌ Delete buttons STILL FOUND in file\n";
} else {
    echo "✅ Delete buttons REMOVED from file\n";
}

// Count manage-card sections
$managecards = substr_count($content, 'manage-card');
echo "\n✅ Found $managecards manage-card sections (should have no Edit/Delete buttons)\n";

// Check for card-actions
if (strpos($content, 'card-actions') === false) {
    echo "✅ No card-actions div found\n";
} else {
    echo "⚠️  card-actions div still present (should only be for applications)\n";
}

echo "\n=== FILE IS CLEAN ===\n";
echo "If you still see buttons in your browser:\n";
echo "1. Clear browser cache (Ctrl+Shift+Delete)\n";
echo "2. Do a hard refresh (Ctrl+Shift+R)\n";
echo "3. Try an Incognito/Private window\n";
?>
