<?php
// require_once 'config/Database.php';

// $db = Database::getInstance()->getConnection();

// echo "<h2>Testing Recent Posts Query</h2>";

// // Test different queries
// $queries = [
//     "Original" => "SELECT * FROM blog_posts WHERE status = 'published' AND published_at <= NOW()",
//     "UTC" => "SELECT * FROM blog_posts WHERE status = 'published' AND published_at <= UTC_TIMESTAMP()",
//     "Simple" => "SELECT * FROM blog_posts WHERE status = 'published' AND published_at IS NOT NULL",
// ];

// foreach ($queries as $name => $query) {
//     echo "<h3>$name Query:</h3>";
//     echo "<pre>$query</pre>";
    
//     try {
//         $stmt = $db->query($query . " LIMIT 3");
//         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
//         echo "Results: " . count($results) . "<br>";
        
//         if (count($results) > 0) {
//             echo "<ul>";
//             foreach ($results as $post) {
//                 echo "<li>" . htmlspecialchars($post['title']) . " (Published: " . $post['published_at'] . ")</li>";
//             }
//             echo "</ul>";
//         }
        
//         // Show current time comparison
//         $stmt = $db->query("SELECT NOW() as now, UTC_TIMESTAMP() as utc");
//         $times = $stmt->fetch(PDO::FETCH_ASSOC);
//         echo "<strong>Server times:</strong><br>";
//         echo "NOW(): " . $times['now'] . "<br>";
//         echo "UTC_TIMESTAMP(): " . $times['utc'] . "<br>";
//         echo "Post published_at: 2025-11-06 01:53:23<br>";
        
//     } catch (Exception $e) {
//         echo "Error: " . $e->getMessage();
//     }
    
//     echo "<hr>";
// }

// // Test with Blog class
// echo "<h3>Blog Class Test:</h3>";
// require_once 'classes/Blog.php';
// $blog = new Blog();
// $recentPosts = $blog->getRecentPosts(3);
// echo "Posts returned: " . count($recentPosts) . "<br>";

// if (count($recentPosts) > 0) {
//     echo "<ul>";
//     foreach ($recentPosts as $post) {
//         echo "<li>" . htmlspecialchars($post['title']) . "</li>";
//     }
//     echo "</ul>";
// } else {
//     echo "<strong style='color:red;'>No posts returned by getRecentPosts()</strong>";
// }
?>
