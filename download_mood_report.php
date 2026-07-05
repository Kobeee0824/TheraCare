<?php
// download_mood_report.php
require_once 'includes.php';
require_once 'vendor/autoload.php';

if (empty($_SESSION['username'])) {
    header("Location: landing.php");
    exit();
}

// Get username from session or GET parameter (for consultant/student views)
$username = $_GET['username'] ?? $_SESSION['username'];
$validFilters = ['today', 'week', 'month', 'year', 'custom'];
$filter = isset($_GET['filter']) && in_array($_GET['filter'], $validFilters) ? $_GET['filter'] : 'week';
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;
$selected_month = $_GET['month'] ?? null;
$selected_date = $_GET['date'] ?? null;

// Handle date selection
if ($selected_date) {
    $filter = 'custom';
    $start_date = $selected_date;
    $end_date = $selected_date;
    $selected_month = null;
}

// Handle month selection
if ($selected_month) {
    $filter = 'custom';
    $start_date = date('Y-m-01', strtotime($selected_month));
    $end_date = date('Y-m-t', strtotime($selected_month));
    $selected_date = null;
}

$moodNames = [
    1 => ['emoji' => '😠', 'name' => 'Angry', 'color' => 'bg-red-100 text-red-800', 'bar_color' => 'rgba(220, 38, 38, 0.7)'],
    2 => ['emoji' => '😰', 'name' => 'Anxious', 'color' => 'bg-orange-100 text-orange-800', 'bar_color' => 'rgba(234, 88, 12, 0.7)'],
    3 => ['emoji' => '😢', 'name' => 'Sad', 'color' => 'bg-blue-100 text-blue-800', 'bar_color' => 'rgba(29, 78, 216, 0.7)'],
    4 => ['emoji' => '😐', 'name' => 'Neutral', 'color' => 'bg-gray-100 text-gray-800', 'bar_color' => 'rgba(107, 114, 128, 0.7)'],
    5 => ['emoji' => '😊', 'name' => 'Happy', 'color' => 'bg-green-100 text-green-800', 'bar_color' => 'rgba(22, 163, 74, 0.7)']
];

// Include the same functions from mood_graphs.php
function getMoodData($username, $filter, $conn, $start_date = null, $end_date = null) {
    try {
        $date_condition = "";
        $group_by = "";
        $date_format = "";
        
        if ($filter === 'custom' && $start_date && $end_date) {
            if ($start_date == $end_date) {
                $date_condition = "DATE(entry_date) = '$start_date'";
                $group_by = "HOUR(entry_date)";
                $date_format = "HOUR(entry_date) AS time_unit";
            } else {
                $date_condition = "entry_date BETWEEN '$start_date' AND '$end_date'";
                $group_by = "DATE(entry_date)";
                $date_format = "DATE(entry_date) AS time_unit";
            }
        } else {
            switch ($filter) {
                case 'today':
                    $date_condition = "DATE(entry_date) = CURDATE()";
                    $group_by = "HOUR(entry_date)";
                    $date_format = "HOUR(entry_date) AS time_unit";
                    break;
                case 'week':
                    $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                    $group_by = "DATE(entry_date)";
                    $date_format = "DATE(entry_date) AS time_unit";
                    break;
                case 'month':
                    $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                    $group_by = "DATE(entry_date)";
                    $date_format = "DATE(entry_date) AS time_unit";
                    break;
                case 'year':
                    $date_condition = "entry_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
                    $group_by = "YEAR(entry_date), MONTH(entry_date)";
                    $date_format = "CONCAT(YEAR(entry_date), '-', LPAD(MONTH(entry_date), 2, '0'), '-01') AS time_unit";
                    break;
            }
        }

        $query = "SELECT $date_format, 
                 AVG(mood_level) AS avg_mood,
                 COUNT(*) AS entry_count
                 FROM mood_entries 
                 WHERE username = ?" . 
                 ($date_condition ? " AND $date_condition" : "") . 
                 " GROUP BY $group_by
                 ORDER BY time_unit ASC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $trend_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $dist_query = "SELECT mood_level, 
                      COUNT(*) AS count,
                      ROUND(COUNT(*)/(SELECT COUNT(*) FROM mood_entries WHERE username = ?" . 
                      ($date_condition ? " AND $date_condition" : "") . ")*100,1) AS percentage
                      FROM mood_entries m
                      WHERE username = ?" . 
                      ($date_condition ? " AND $date_condition" : "") . 
                      " GROUP BY mood_level
                      ORDER BY mood_level ASC";
        
        $stmt = $conn->prepare($dist_query);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $dist_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $entries_query = "SELECT *, 
                         DATE_FORMAT(entry_date, '%Y-%m-%d %H:%i') AS formatted_date,
                         TIMESTAMPDIFF(HOUR, entry_date, NOW()) AS hours_ago
                         FROM mood_entries 
                         WHERE username = ?" . 
                         ($date_condition ? " AND $date_condition" : "") . 
                         " ORDER BY entry_date DESC";
        
        $stmt = $conn->prepare($entries_query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $entries = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return [
            'trend' => $trend_data,
            'distribution' => $dist_data,
            'entries' => $entries
        ];
    } catch (Exception $e) {
        error_log($e->getMessage());
        return ['trend' => [], 'distribution' => [], 'entries' => []];
    }
}

function getDateRangeLabel($filter, $start_date, $end_date, $selected_month, $selected_date) {
    if ($selected_date) {
        return date('M j, Y', strtotime($selected_date));
    }
    
    if ($selected_month) {
        return date('F Y', strtotime($selected_month));
    }
    
    switch ($filter) {
        case 'today': return date('M j, Y');
        case 'week': return "Last 7 Days";
        case 'month': return "Last 30 Days";
        case 'year': return "Last 12 Months";
        case 'custom': 
            if ($start_date == $end_date) {
                return date('M j, Y', strtotime($start_date));
            }
            $start = date('M j, Y', strtotime($start_date));
            $end = date('M j, Y', strtotime($end_date));
            return "$start to $end";
        default: return "Recent Data";
    }
}

// Get data
$mood_data = getMoodData($username, $filter, $conn, $start_date, $end_date);
$date_label = getDateRangeLabel($filter, $start_date, $end_date, $selected_month, $selected_date);

// Calculate summary statistics
$total_entries = array_sum(array_column($mood_data['distribution'], 'count'));
$avg_mood = 0;
if ($total_entries > 0) {
    $avg_mood = round(array_sum(array_map(
        fn($entry) => $entry['mood_level'] * $entry['count'], 
        $mood_data['distribution']
    )) / $total_entries, 2);
}

$most_frequent = array_reduce($mood_data['distribution'], function($carry, $item) {
    return ($carry['count'] ?? 0) < $item['count'] ? $item : $carry;
}, []);

$positive = array_sum(array_map(
    fn($entry) => in_array($entry['mood_level'], [4,5]) ? $entry['count'] : 0, 
    $mood_data['distribution']
));
$positivity_ratio = $total_entries > 0 ? round(($positive / $total_entries) * 100) : 0;

// Create PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('TheraCare Mood Tracking System');
$pdf->SetAuthor('TheraCare');
$pdf->SetTitle('Mood Tracking Report - ' . $date_label);
$pdf->SetSubject('Mood Analysis Report');

// Set margins
$pdf->SetMargins(20, 25, 20);
$pdf->SetHeaderMargin(15);
$pdf->SetFooterMargin(15);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(true);

// Add a page
$pdf->AddPage();

// Add TheraCare logo centered at the top if available
$logoPath = __DIR__ . '/theracarelogo.png';
if (file_exists($logoPath)) {
    $logoWidth = 30;
    $startY = 15;
    $x = ($pdf->getPageWidth() - $logoWidth) / 2;
    $pdf->Image($logoPath, $x, $startY, $logoWidth, 0, 'PNG');
    $pdf->SetY($startY + $logoWidth + 6);
}

// Set font
$pdf->SetFont('helvetica', 'B', 22);
$pdf->SetTextColor(59, 130, 246); // Blue color
$pdf->Cell(0, 12, 'TheraCare Mood Tracking Report', 0, 1, 'C');
$pdf->Ln(8);

$pdf->SetFont('helvetica', '', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 6, 'Student: ' . $username, 0, 1, 'C');
$pdf->Cell(0, 6, 'Period: ' . $date_label, 0, 1, 'C');
$pdf->Cell(0, 6, 'Generated: ' . date('F j, Y \a\t g:i A'), 0, 1, 'C');
$pdf->SetY(max(60, $pdf->GetY() + 10));

// Mood Summary Section
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 12, 'Mood Summary', 0, 1);
$pdf->Ln(8);

// Summary table with thin borders
$pdf->SetFillColor(248, 250, 252);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->SetLineWidth(0.1); // Thin borders

// Header row
$pdf->Cell(45, 10, 'Total Entries', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Average Mood', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Most Frequent', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Positivity %', 1, 1, 'C', true);

// Data row
$pdf->SetFont('helvetica', '', 11);
$pdf->SetFillColor(255, 255, 255);
$pdf->Cell(45, 10, $total_entries, 1, 0, 'C', true);
$pdf->Cell(45, 10, $moodNames[round($avg_mood)]['name'] . ' (' . round($avg_mood, 1) . ')', 1, 0, 'C', true);
$pdf->Cell(45, 10, $moodNames[$most_frequent['mood_level']]['name'] . ' (' . $most_frequent['percentage'] . '%)', 1, 0, 'C', true);
$pdf->Cell(45, 10, $positivity_ratio . '%', 1, 1, 'C', true);

$pdf->Ln(20);

// Mood Trend Section
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 12, 'Mood Trend Over Time', 0, 1);
$pdf->Ln(3);

// Add chart title below section title
$pdf->SetFont('helvetica', 'B', 11);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Mood Level Over Time (Higher is Better)', 0, 1, 'C');
$pdf->Ln(5);

if (!empty($mood_data['trend'])) {
    // Create a simple line graph visualization
    $graph_width = 150;
    $graph_height = 90;
    $graph_x = 20;
    $graph_y = $pdf->GetY();
    
    // Draw graph background
    $pdf->SetFillColor(248, 250, 252);
    $pdf->Rect($graph_x, $graph_y, $graph_width, $graph_height, 'F');
    $pdf->Rect($graph_x, $graph_y, $graph_width, $graph_height, 'D');
    
    // Calculate graph dimensions
    $data_count = count($mood_data['trend']);
    $min_mood = 1;
    $max_mood = 5;
    $mood_range = $max_mood - $min_mood;
    
    // Draw Y-axis labels and grid lines
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetTextColor(80, 80, 80);
    for ($i = 1; $i <= 5; $i++) {
        $y_pos = $graph_y + $graph_height - (($i - $min_mood) / $mood_range) * ($graph_height - 25) - 12;
        $pdf->SetXY($graph_x - 18, $y_pos - 3);
        $pdf->Cell(15, 5, $moodNames[$i]['name'], 0, 0, 'R');
        
        // Draw horizontal grid line
        $pdf->SetDrawColor(220, 220, 220);
        $pdf->Line($graph_x + 15, $y_pos, $graph_x + $graph_width - 15, $y_pos);
    }
    
    // Draw X-axis labels
    $pdf->SetTextColor(80, 80, 80);
    $pdf->SetFont('helvetica', '', 8);
    $label_spacing = ($graph_width - 30) / max($data_count - 1, 1);
    $point_index = 0;
    
    foreach ($mood_data['trend'] as $entry) {
        $x_pos = $graph_x + 15 + ($point_index * $label_spacing);
        $y_pos = $graph_y + $graph_height - 8;
        
        // Generate time label
        $time_label = '';
        if ($selected_date || ($filter == 'custom' && $start_date == $end_date)) {
            $time_label = date('ga', mktime($entry['time_unit'], 0, 0));
        } elseif ($selected_month || ($filter == 'custom' && $start_date != $end_date)) {
            $time_label = date('jS', strtotime($entry['time_unit']));
        } elseif ($filter == 'today') {
            $time_label = date('ga', mktime($entry['time_unit'], 0, 0));
        } elseif ($filter == 'week') {
            $time_label = date('M j', strtotime($entry['time_unit']));
        } elseif ($filter == 'month') {
            $time_label = date('M j', strtotime($entry['time_unit']));
        } elseif ($filter == 'year') {
            $time_label = date('M Y', strtotime($entry['time_unit']));
        }
        
        $pdf->SetXY($x_pos - 12, $y_pos + 3);
        $pdf->Cell(24, 4, $time_label, 0, 0, 'C');
        
        $point_index++;
    }
    
    // Draw the line graph
    $pdf->SetDrawColor(59, 130, 246); // Blue color
    $pdf->SetLineWidth(2.5);
    
    $point_index = 0;
    $prev_x = null;
    $prev_y = null;
    
    foreach ($mood_data['trend'] as $entry) {
        $x_pos = $graph_x + 15 + ($point_index * $label_spacing);
        $y_pos = $graph_y + $graph_height - (($entry['avg_mood'] - $min_mood) / $mood_range) * ($graph_height - 25) - 12;
        
        // Draw data point
        $pdf->SetFillColor(59, 130, 246);
        $pdf->Circle($x_pos, $y_pos, 3, 0, 360, 'F');
        
        // Draw line to previous point
        if ($prev_x !== null && $prev_y !== null) {
            $pdf->Line($prev_x, $prev_y, $x_pos, $y_pos);
        }
        
        $prev_x = $x_pos;
        $prev_y = $y_pos;
        $point_index++;
    }
    
    // Move cursor below the graph
    $pdf->SetY($graph_y + $graph_height + 15);
    
    // Add data table below the graph
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetTextColor(59, 130, 246);
    $pdf->Cell(0, 10, 'Detailed Data', 0, 1);
    $pdf->Ln(5);
    
    // Create detailed data table with thin borders
    $pdf->SetFillColor(248, 250, 252);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->SetLineWidth(0.1); // Thin borders
    
    $pdf->Cell(55, 8, 'Time Period', 1, 0, 'C', true);
    $pdf->Cell(40, 8, 'Avg Mood', 1, 0, 'C', true);
    $pdf->Cell(35, 8, 'Entries', 1, 1, 'C', true);
    
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetFillColor(255, 255, 255);
    foreach ($mood_data['trend'] as $entry) {
        $time_label = '';
        if ($selected_date || ($filter == 'custom' && $start_date == $end_date)) {
            $time_label = date('ga', mktime($entry['time_unit'], 0, 0));
        } elseif ($selected_month || ($filter == 'custom' && $start_date != $end_date)) {
            $time_label = date('jS', strtotime($entry['time_unit']));
        } elseif ($filter == 'today') {
            $time_label = date('ga', mktime($entry['time_unit'], 0, 0));
        } elseif ($filter == 'week') {
            $time_label = date('M j', strtotime($entry['time_unit']));
        } elseif ($filter == 'month') {
            $time_label = date('M j', strtotime($entry['time_unit']));
        } elseif ($filter == 'year') {
            $time_label = date('M Y', strtotime($entry['time_unit']));
        }
        
        $pdf->Cell(55, 8, $time_label, 1, 0, 'C', true);
        $pdf->Cell(40, 8, round($entry['avg_mood'], 1), 1, 0, 'C', true);
        $pdf->Cell(35, 8, $entry['entry_count'], 1, 1, 'C', true);
    }
} else {
    $pdf->SetFont('helvetica', '', 12);
    $pdf->SetTextColor(128, 128, 128);
    $pdf->Cell(0, 8, 'No trend data available for this period', 0, 1);
}

$pdf->Ln(25);

// Mood Distribution Section
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 12, 'Mood Distribution', 0, 1);
$pdf->Ln(3);

// Add chart title below section title
$pdf->SetFont('helvetica', 'B', 11);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Mood Distribution Chart', 0, 1, 'C');
$pdf->Ln(5);

if (!empty($mood_data['distribution'])) {
    // Create a simple bar chart visualization
    $chart_width = 160;
    $chart_height = 70;
    $chart_x = 20;
    $chart_y = $pdf->GetY();
    
    // Draw chart background
    $pdf->SetFillColor(248, 250, 252);
    $pdf->Rect($chart_x, $chart_y, $chart_width, $chart_height, 'F');
    $pdf->Rect($chart_x, $chart_y, $chart_width, $chart_height, 'D');
    
    // Calculate bar dimensions
    $max_count = max(array_column($mood_data['distribution'], 'count'));
    $bar_count = count($mood_data['distribution']);
    $total_spacing = ($bar_count - 1) * 6; // 6px spacing between bars
    $available_width = $chart_width - 40; // 20px margin on each side
    $bar_width = ($available_width - $total_spacing) / $bar_count;
    $bar_spacing = 6;
    
    // Draw bars
    $bar_index = 0;
    $colors = [
        [220, 38, 38],   // Red for Angry
        [234, 88, 12],   // Orange for Anxious  
        [29, 78, 216],   // Blue for Sad
        [107, 114, 128], // Gray for Neutral
        [22, 163, 74]    // Green for Happy
    ];
    
    foreach ($mood_data['distribution'] as $entry) {
        $bar_height = ($entry['count'] / $max_count) * ($chart_height - 30);
        $bar_x = $chart_x + 20 + ($bar_index * ($bar_width + $bar_spacing));
        $bar_y = $chart_y + $chart_height - 20 - $bar_height;
        
        // Set bar color
        $color_index = $entry['mood_level'] - 1;
        $pdf->SetFillColor($colors[$color_index][0], $colors[$color_index][1], $colors[$color_index][2]);
        
        // Draw bar
        $pdf->Rect($bar_x, $bar_y, $bar_width, $bar_height, 'F');
        
        // Draw bar outline
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->Rect($bar_x, $bar_y, $bar_width, $bar_height, 'D');
        
        // Add count label on top of bar
        if ($bar_height > 10) {
            $pdf->SetFont('helvetica', 'B', 9);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetXY($bar_x, $bar_y - 10);
            $pdf->Cell($bar_width, 6, $entry['count'], 0, 0, 'C');
        }
        
        // Add mood label below chart
        $pdf->SetFont('helvetica', '', 7);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY($bar_x, $chart_y + $chart_height - 12);
        $pdf->Cell($bar_width, 4, $moodNames[$entry['mood_level']]['name'], 0, 0, 'C');
        
        $bar_index++;
    }
    
    // Move cursor below the chart
    $pdf->SetY($chart_y + $chart_height + 15);
    
    // Add detailed table below the chart
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->SetTextColor(59, 130, 246);
    $pdf->Cell(0, 10, 'Detailed Breakdown', 0, 1);
    $pdf->Ln(5);
    
    // Create detailed distribution table with thin borders
    $pdf->SetFillColor(248, 250, 252);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->SetLineWidth(0.1); // Thin borders
    
    $pdf->Cell(65, 8, 'Mood', 1, 0, 'C', true);
    $pdf->Cell(45, 8, 'Count', 1, 0, 'C', true);
    $pdf->Cell(40, 8, 'Percentage', 1, 1, 'C', true);
    
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetFillColor(255, 255, 255);
    foreach ($mood_data['distribution'] as $entry) {
        $mood_label = $moodNames[$entry['mood_level']]['name'];
        $pdf->Cell(65, 8, $mood_label, 1, 0, 'C', true);
        $pdf->Cell(45, 8, $entry['count'], 1, 0, 'C', true);
        $pdf->Cell(40, 8, $entry['percentage'] . '%', 1, 1, 'C', true);
    }
} else {
    $pdf->SetFont('helvetica', '', 12);
    $pdf->SetTextColor(128, 128, 128);
    $pdf->Cell(0, 8, 'No distribution data available for this period', 0, 1);
}

$pdf->Ln(25);

// Recent Mood Entries Section
$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 12, 'Recent Mood Entries', 0, 1);
$pdf->Ln(8);

if (!empty($mood_data['entries'])) {
    $entry_count = 0;
    foreach ($mood_data['entries'] as $entry) {
        if ($entry_count >= 15) break; // Limit to 15 entries to avoid PDF overflow
        
        $hours_ago = $entry['hours_ago'];
        $time_text = $hours_ago < 1 ? 'Less than an hour ago' : 
                    ($hours_ago < 24 ? "$hours_ago " . ($hours_ago == 1 ? 'hour' : 'hours') . ' ago' : 
                    $entry['formatted_date']);
        
        // Entry header with thin borders
        $pdf->SetFillColor(248, 250, 252);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetLineWidth(0.1); // Thin borders
        $pdf->Cell(0, 10, $moodNames[$entry['mood_level']]['name'] . ' - ' . $time_text, 1, 1, 'L', true);
        
        // Entry details
        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFillColor(255, 255, 255);
        
        if (!empty($entry['notes'])) {
            $pdf->MultiCell(0, 7, 'Reason: ' . $entry['notes'], 1, 'L', true);
        } else {
            $pdf->Cell(0, 7, 'No reason provided', 1, 1, 'L', true);
        }
        
        $pdf->Ln(3);
        $entry_count++;
    }
    
    if (count($mood_data['entries']) > 15) {
        $pdf->SetFont('helvetica', 'I', 9);
        $pdf->SetTextColor(128, 128, 128);
        $pdf->Cell(0, 8, '... and ' . (count($mood_data['entries']) - 15) . ' more entries', 0, 1, 'C');
    }
} else {
    $pdf->SetFont('helvetica', '', 12);
    $pdf->SetTextColor(128, 128, 128);
    $pdf->Cell(0, 8, 'No mood entries found for this period', 0, 1);
}

$pdf->Ln(20);

// Footer
$pdf->SetFont('helvetica', 'I', 9);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 8, 'This report was generated by TheraCare Mood Tracking System', 0, 1, 'C');
$pdf->Cell(0, 8, 'For support, please contact your counselor or administrator', 0, 1, 'C');

// Output the PDF
try {
    $filename = 'mood_report_' . $username . '_' . date('Y-m-d_H-i-s') . '.pdf';
    $pdf->Output($filename, 'D'); // 'D' forces download
} catch (Exception $e) {
    error_log('PDF Generation Error: ' . $e->getMessage());
    header('Content-Type: text/html');
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Error</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
            .error { color: #e74c3c; background: #fdf2f2; padding: 20px; border-radius: 8px; }
        </style>
    </head>
    <body>
        <div class="error">
            <h2>Error Generating PDF Report</h2>
            <p>There was an error generating your mood tracking report. Please try again later.</p>
            <p><a href="mood_graphs.php">← Back to Mood Analysis</a></p>
        </div>
    </body>
    </html>';
    exit();
}
?>
