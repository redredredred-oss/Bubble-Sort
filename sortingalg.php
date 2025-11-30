<?php
/**
 * Bubble Sort Implementation in PHP
 * 
 * This program accepts an array of integers via HTML form and sorts them
 * using the Bubble Sort algorithm (not built-in sort functions).
 * It displays the original array, sorted array, and number of swaps performed.
 */

/**
 * Bubble Sort Algorithm
 * 
 * Sorts an array using the bubble sort algorithm by repeatedly stepping
 * through the list, comparing adjacent elements and swapping them if they
 * are in the wrong order.
 * 
 * @param array $arr The array to be sorted
 * @param string $order Sort order: 'asc' for ascending, 'desc' for descending
 * @return array Returns an array containing the sorted array and swap count
 */
function bubbleSort($arr, $order = 'asc') {
    $n = count($arr);
    $swapCount = 0;
    $sortedArray = $arr; // Create a copy to preserve original array
    
    // Outer loop for number of passes
    for ($i = 0; $i < $n - 1; $i++) {
        $swapped = false;
        
        // Inner loop for comparisons in each pass
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Determine comparison based on sort order
            if ($order == 'asc') {
                $shouldSwap = $sortedArray[$j] > $sortedArray[$j + 1];
            } else {
                $shouldSwap = $sortedArray[$j] < $sortedArray[$j + 1];
            }
            
            // Swap elements if they are in the wrong order
            if ($shouldSwap) {
                // Perform swap
                $temp = $sortedArray[$j];
                $sortedArray[$j] = $sortedArray[$j + 1];
                $sortedArray[$j + 1] = $temp;
                
                $swapCount++;
                $swapped = true;
            }
        }
        
        // If no swapping occurred, array is already sorted
        if (!$swapped) {
            break;
        }
    }
    
    return [
        'sortedArray' => $sortedArray,
        'swapCount' => $swapCount
    ];
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user input
    $input = $_POST['numbers'];
    $order = $_POST['order'];
    
    // Convert input string to array of integers
    $numbers = array_map('intval', explode(',', $input));
    
    // Perform bubble sort
    $result = bubbleSort($numbers, $order);
    
    // Display results
    echo "<h2>Sorting Results:</h2>";
    echo "Original Array: [" . implode(', ', $numbers) . "]<br>";
    echo "Sorted (" . ($order == 'asc' ? 'ascending' : 'descending') . "): [" . implode(', ', $result['sortedArray']) . "]<br>";
    echo "Total Swaps: " . $result['swapCount'] . "<br><br>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bubble Sort</title>
</head>
<body>
    <h1>Bubble Sort Implementation</h1>
    
    <form method="POST">
        <label for="numbers">Enter numbers (comma-separated):</label><br>
        <input type="text" id="numbers" name="numbers" value="9, 2, 7, 4, 3" required><br><br>
        
        <label for="order">Sort Order:</label><br>
        <select id="order" name="order" required>
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
        </select><br><br>
        
        <input type="submit" value="Sort Array">
    </form>
</body>
</html>