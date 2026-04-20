<?php
session_start();
include 'koneksi.php';

// --- FUNGSI AUTENTIKASI ---

function login($username, $password) {
    global $conn;
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    
    // Check Admins table first
    $query_admin = "SELECT *, 'admin' as role FROM admins WHERE username = '$username' AND password = '$password'";
    $result_admin = mysqli_query($conn, $query_admin);
    
    if ($result_admin && mysqli_num_rows($result_admin) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($result_admin);
        return true;
    }
    
    // Check Members table
    $query_member = "SELECT *, 'member' as role FROM members WHERE username = '$username' AND password = '$password'";
    $result_member = mysqli_query($conn, $query_member);
    
    if ($result_member && mysqli_num_rows($result_member) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($result_member);
        return true;
    }
    
    return false;
}

function register($username, $password, $full_name, $role = 'member') {
    global $conn;
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    $full_name = mysqli_real_escape_string($conn, $full_name);
    
    if ($role === 'admin') {
        $query = "INSERT INTO admins (username, password, full_name) 
                  VALUES ('$username', '$password', '$full_name')";
    } else {
        $query = "INSERT INTO members (username, password, full_name) 
                  VALUES ('$username', '$password', '$full_name')";
    }
    
    return mysqli_query($conn, $query);
}

function logout() {
    session_destroy();
    header('Location: index.php');
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return (isLoggedIn() && $_SESSION['user']['role'] === 'admin');
}

// --- FUNGSI MANAJEMEN BUKU ---

function getAllBooks($categories = [], $search = '', $status = '') {
    global $conn;
    $query = "SELECT * FROM books WHERE 1=1";
    
    // Filter by category
    if (!empty($categories) && !in_array('Semua', $categories)) {
        $escaped_cats = array_map(function($cat) use ($conn) {
            return "'" . mysqli_real_escape_string($conn, $cat) . "'";
        }, $categories);
        $cat_list = implode(',', $escaped_cats);
        $query .= " AND category IN ($cat_list)";
    }

    // Filter by search query
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $query .= " AND (title LIKE '%$search%' OR author LIKE '%$search%' OR isbn LIKE '%$search%' OR category LIKE '%$search%')";
    }

    // Filter by status (availability)
    if ($status === 'available') {
        $query .= " AND stock > 0";
    } elseif ($status === 'out_of_stock') {
        $query .= " AND stock <= 0";
    }
    
    $query .= " ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function upsertBook($book_data) {
    global $conn;
    $title = mysqli_real_escape_string($conn, $book_data['title']);
    $author = mysqli_real_escape_string($conn, $book_data['author']);
    $isbn = mysqli_real_escape_string($conn, $book_data['isbn']);
    $cat = mysqli_real_escape_string($conn, $book_data['category']);
    $stock = $book_data['stock'];
    $cover = $book_data['cover'];
    $pdf = isset($book_data['pdf_file']) ? $book_data['pdf_file'] : '';

    if (isset($book_data['id']) && $book_data['id'] != '') {
        $id = $book_data['id'];
        $query = "UPDATE books SET title='$title', author='$author', isbn='$isbn', category='$cat', stock=$stock, cover='$cover', pdf_file='$pdf' WHERE id=$id";
    } else {
        $query = "INSERT INTO books (title, author, isbn, category, stock, cover, pdf_file) VALUES ('$title', '$author', '$isbn', '$cat', $stock, '$cover', '$pdf')";
    }
    return mysqli_query($conn, $query);
}

function deleteBook($id) {
    global $conn;
    return mysqli_query($conn, "DELETE FROM books WHERE id=$id");
}

function getStats() {
    global $conn;
    $books = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM books"));
    $loans = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM loans"));
    $late = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM loans WHERE status='terlambat'"));
    $members = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM members"));
    
    // Data untuk grafik (peminjaman 7 hari terakhir)
    $chart_data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $label = date('d M', strtotime($date));
        $res = mysqli_query($conn, "SELECT COUNT(id) as count FROM loans WHERE DATE(loan_date) = '$date'");
        $row = mysqli_fetch_assoc($res);
        $chart_data[] = ['label' => $label, 'count' => (int)$row['count']];
    }

    return [
        'total_books' => $books,
        'total_loans' => $loans,
        'total_late' => $late,
        'total_members' => $members,
        'chart_data' => $chart_data
    ];
}

function getAllLoans($status = '', $search = '') {
    global $conn;
    $where = "WHERE 1=1";
    if ($status) {
        $status = mysqli_real_escape_string($conn, $status);
        $where .= " AND l.status = '$status'";
    }
    if ($search) {
        $search = mysqli_real_escape_string($conn, $search);
        $where .= " AND (m.full_name LIKE '%$search%' OR b.title LIKE '%$search%')";
    }

    $query = "SELECT l.*, b.title as book_title, b.category as book_category, m.full_name as member_name 
              FROM loans l 
              JOIN books b ON l.book_id = b.id 
              JOIN members m ON l.member_id = m.id 
              $where
              ORDER BY l.loan_date DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function borrowBook($member_id, $book_id) {
    global $conn;
    $member_id = (int)$member_id;
    $book_id = (int)$book_id;
    
    if ($member_id <= 0 || $book_id <= 0) return false;

    // Set due date to 7 days from now
    $loan_date = date('Y-m-d H:i:s');
    $due_date = date('Y-m-d', strtotime('+7 days'));
    
    // Check if already borrowed and not returned or still pending
    $check_query = "SELECT * FROM loans WHERE member_id = $member_id AND book_id = $book_id AND status IN ('pinjam', 'pending')";
    $check_res = mysqli_query($conn, $check_query);
    if ($check_res && mysqli_num_rows($check_res) > 0) return false;

    // Insert loan with 'pending' status. Stock is NOT decreased yet.
    $query = "INSERT INTO loans (book_id, member_id, loan_date, due_date, status) 
              VALUES ($book_id, $member_id, '$loan_date', '$due_date', 'pending')";
    return mysqli_query($conn, $query);
}

function approveLoan($loan_id) {
    global $conn;
    $loan_id = (int)$loan_id;
    
    // Get loan info
    $query_loan = "SELECT book_id FROM loans WHERE id = $loan_id AND status = 'pending'";
    $res_loan = mysqli_query($conn, $query_loan);
    $loan = mysqli_fetch_assoc($res_loan);
    
    if ($loan) {
        $book_id = $loan['book_id'];
        
        // Check stock
        $res_stock = mysqli_query($conn, "SELECT stock FROM books WHERE id = $book_id");
        $book = mysqli_fetch_assoc($res_stock);
        
        if ($book && $book['stock'] > 0) {
            // Update status to 'pinjam' and decrease stock
            mysqli_query($conn, "UPDATE loans SET status = 'pinjam' WHERE id = $loan_id");
            mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = $book_id");
            return true;
        }
    }
    return false;
}

function rejectLoan($loan_id) {
    global $conn;
    $loan_id = (int)$loan_id;
    return mysqli_query($conn, "UPDATE loans SET status = 'ditolak' WHERE id = $loan_id");
}

function getMemberLoans($member_id) {
    global $conn;
    $query = "SELECT l.*, b.title as book_title, b.category as book_category, b.pdf_file, b.cover 
              FROM loans l 
              JOIN books b ON l.book_id = b.id 
              WHERE l.member_id = $member_id 
              ORDER BY l.loan_date DESC";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function returnBook($loan_id) {
    global $conn;
    $loan_id = (int)$loan_id;
    $query = "SELECT l.*, b.id as book_id FROM loans l JOIN books b ON l.book_id = b.id WHERE l.id = $loan_id AND l.status = 'pinjam'";
    $res = mysqli_query($conn, $query);
    if ($loan = mysqli_fetch_assoc($res)) {
        $book_id = $loan['book_id'];
        $member_id = $loan['member_id'];
        $due_date = $loan['due_date'];

        mysqli_query($conn, "UPDATE loans SET status = 'kembali' WHERE id = $loan_id");
        mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id = $book_id");

        // Hitung denda jika terlambat
        $today = date('Y-m-d');
        $days_late = (int)((strtotime($today) - strtotime($due_date)) / 86400);
        if ($days_late > 0) {
            $amount = $days_late * 1000; // Rp 1.000 per hari
            mysqli_query($conn, "INSERT INTO fines (loan_id, member_id, days_late, amount, status)
                VALUES ($loan_id, $member_id, $days_late, $amount, 'belum_bayar')");
        }
        return true;
    }
    return false;
}
function getLibraryReport($month = null, $year = null) {
    global $conn;
    $where = "WHERE 1=1";
    if ($month) $where .= " AND MONTH(l.loan_date) = $month";
    if ($year) $where .= " AND YEAR(l.loan_date) = $year";

    $query = "SELECT l.*, b.title as book_title, b.category as book_category, m.full_name as member_name 
              FROM loans l 
              JOIN books b ON l.book_id = b.id 
              JOIN members m ON l.member_id = m.id 
              $where
              ORDER BY l.loan_date DESC";
    $result = mysqli_query($conn, $query);
    $loans = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Calculate Stats for this period
    $total = count($loans);
    $returned = 0;
    $late = 0;
    foreach ($loans as $l) {
        if ($l['status'] == 'kembali') $returned++;
        if ($l['status'] == 'terlambat' || (strtotime($l['due_date']) < time() && $l['status'] == 'pinjam')) $late++;
    }

    return [
        'loans' => $loans,
        'stats' => [
            'total' => $total,
            'returned' => $returned,
            'late' => $late
        ]
    ];
}

// --- FUNGSI PESAN KONTAK ---

function saveContactMessage($name, $email, $subject, $message) {
    global $conn;
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $subject = mysqli_real_escape_string($conn, $subject);
    $message = mysqli_real_escape_string($conn, $message);
    
    $query = "INSERT INTO messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    return mysqli_query($conn, $query);
}

function getAllMessages($search = '') {
    global $conn;
    $where = "WHERE 1=1";
    if ($search) {
        $search = mysqli_real_escape_string($conn, $search);
        $where .= " AND (name LIKE '%$search%' OR subject LIKE '%$search%' OR email LIKE '%$search%')";
    }
    $query = "SELECT * FROM messages $where ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function deleteMessage($id) {
    global $conn;
    $id = (int)$id;
    return mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
}

// --- FUNGSI BERITA ---

function getNews($limit = null, $category = '', $search = '') {
    global $conn;
    $where = "WHERE 1=1";
    if ($category && $category != 'Semua') {
        $category = mysqli_real_escape_string($conn, $category);
        $where .= " AND category = '$category'";
    }
    if ($search) {
        $search = mysqli_real_escape_string($conn, $search);
        $where .= " AND (title LIKE '%$search%' OR excerpt LIKE '%$search%')";
    }

    $query = "SELECT * FROM news $where ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getNewsByCategory($category) {
    global $conn;
    $category = mysqli_real_escape_string($conn, $category);
    $query = "SELECT * FROM news WHERE category = '$category' ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function upsertNews($news_data) {
    global $conn;
    $title = mysqli_real_escape_string($conn, $news_data['title']);
    $excerpt = mysqli_real_escape_string($conn, $news_data['excerpt']);
    $content = mysqli_real_escape_string($conn, $news_data['content']);
    $image = mysqli_real_escape_string($conn, $news_data['image']);
    $category = mysqli_real_escape_string($conn, $news_data['category']);

    if (isset($news_data['id']) && $news_data['id'] != '') {
        $id = (int)$news_data['id'];
        $query = "UPDATE news SET title='$title', excerpt='$excerpt', content='$content', image='$image', category='$category' WHERE id=$id";
    } else {
        $query = "INSERT INTO news (title, excerpt, content, image, category, created_at) VALUES ('$title', '$excerpt', '$content', '$image', '$category', NOW())";
    }
    return mysqli_query($conn, $query);
}

function deleteNews($id) {
    global $conn;
    $id = (int)$id;
    return mysqli_query($conn, "DELETE FROM news WHERE id=$id");
}

function isBorrowedByUser($book_id, $user_id) {
    global $conn;
    $book_id = (int)$book_id;
    $user_id = (int)$user_id;
    $query = "SELECT * FROM loans WHERE book_id = $book_id AND member_id = $user_id AND status = 'pinjam'";
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) > 0;
}

function getAllMembers($search = '') {
    global $conn;
    $where = "WHERE 1=1";
    if ($search) {
        $search = mysqli_real_escape_string($conn, $search);
        $where .= " AND (m.full_name LIKE '%$search%' OR m.username LIKE '%$search%')";
    }
    $query = "SELECT m.*, 
                (SELECT COUNT(*) FROM loans l WHERE l.member_id = m.id AND l.status IN ('pinjam','pending')) as active_loans,
                (SELECT COUNT(*) FROM loans l2 WHERE l2.member_id = m.id) as total_loans
              FROM members m
              $where
              ORDER BY m.id DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function deleteMember($id) {
    global $conn;
    $id = (int)$id;
    return mysqli_query($conn, "DELETE FROM members WHERE id = $id");
}

// --- FUNGSI DENDA ---

function getFines($status = '', $search = '', $start_date = '', $end_date = '') {
    global $conn;
    // Cek apakah tabel fines sudah ada
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'fines'");
    if (mysqli_num_rows($check) == 0) return [];

    $where = "WHERE 1=1";
    if ($status) {
        $status = mysqli_real_escape_string($conn, $status);
        $where .= " AND f.status = '$status'";
    }
    if ($search) {
        $search = mysqli_real_escape_string($conn, $search);
        $where .= " AND (m.full_name LIKE '%$search%' OR b.title LIKE '%$search%')";
    }
    if ($start_date) {
        $start_date = mysqli_real_escape_string($conn, $start_date);
        $where .= " AND DATE(l.loan_date) >= '$start_date'";
    }
    if ($end_date) {
        $end_date = mysqli_real_escape_string($conn, $end_date);
        $where .= " AND DATE(l.loan_date) <= '$end_date'";
    }
    
    $query = "SELECT f.*, m.full_name as member_name, m.username as member_username,
                b.title as book_title, l.loan_date, l.due_date
              FROM fines f
              JOIN members m ON f.member_id = m.id
              JOIN loans l ON f.loan_id = l.id
              JOIN books b ON l.book_id = b.id
              $where
              ORDER BY f.created_at DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function markFinePaid($fine_id) {
    global $conn;
    $fine_id = (int)$fine_id;
    return mysqli_query($conn, "UPDATE fines SET status='lunas', paid_at=NOW() WHERE id=$fine_id");
}

function getFineStats() {
    global $conn;
    // Cek apakah tabel fines sudah ada
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'fines'");
    if (mysqli_num_rows($check) == 0) return ['total_amount'=>0, 'paid_amount'=>0, 'unpaid_amount'=>0, 'total_count'=>0, 'unpaid_count'=>0];

    $res = mysqli_query($conn, "SELECT
        SUM(amount) as total_amount,
        SUM(CASE WHEN status='lunas' THEN amount ELSE 0 END) as paid_amount,
        SUM(CASE WHEN status='belum_bayar' THEN amount ELSE 0 END) as unpaid_amount,
        COUNT(*) as total_count,
        SUM(CASE WHEN status='belum_bayar' THEN 1 ELSE 0 END) as unpaid_count
    FROM fines");
    $row = mysqli_fetch_assoc($res);
    return [
        'total_amount'  => (int)($row['total_amount'] ?? 0),
        'paid_amount'   => (int)($row['paid_amount'] ?? 0),
        'unpaid_amount' => (int)($row['unpaid_amount'] ?? 0),
        'total_count'   => (int)($row['total_count'] ?? 0),
        'unpaid_count'  => (int)($row['unpaid_count'] ?? 0),
    ];
}

// Ambil pinjaman aktif yang sudah melewati jatuh tempo (denda berjalan, belum tersimpan di fines)
function getActiveLateLoans() {
    global $conn;
    $today = date('Y-m-d');
    // Ambil loans yang terlambat tapi belum ada record di fines
    $query = "SELECT l.*, m.full_name as member_name, m.username as member_username, b.title as book_title,
                DATEDIFF('$today', l.due_date) as days_late,
                DATEDIFF('$today', l.due_date) * 1000 as amount
              FROM loans l
              JOIN members m ON l.member_id = m.id
              JOIN books b ON l.book_id = b.id
              WHERE l.status IN ('pinjam', 'terlambat')
                AND l.due_date < '$today'
                AND l.id NOT IN (SELECT loan_id FROM fines)
              ORDER BY l.due_date ASC";

    // Cek apakah tabel fines ada
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'fines'");
    if (mysqli_num_rows($check) == 0) return [];

    $result = mysqli_query($conn, $query);
    if (!$result) return [];
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
// --- FUNGSI CRUD TRANSAKSI ADMIN ---

function saveLoan($data) {
    global $conn;
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    $member_id = (int)$data['member_id'];
    $book_id = (int)$data['book_id'];
    $loan_date = mysqli_real_escape_string($conn, $data['loan_date']);
    $due_date = mysqli_real_escape_string($conn, $data['due_date']);
    $new_status = mysqli_real_escape_string($conn, $data['status']);

    if ($id > 0) {
        $old_res = mysqli_query($conn, "SELECT status, book_id FROM loans WHERE id = $id");
        $old_loan = mysqli_fetch_assoc($old_res);
        $old_status = $old_loan['status'] ?? '';
        $old_book_id = $old_loan['book_id'] ?? $book_id;

        // Update existing loan
        $query = "UPDATE loans SET 
                    member_id = $member_id, 
                    book_id = $book_id, 
                    loan_date = '$loan_date', 
                    due_date = '$due_date', 
                    status = '$new_status' 
                  WHERE id = $id";
        $res = mysqli_query($conn, $query);

        if ($res && $old_status !== $new_status) {
            // Restore old stock if returning
            if (($old_status === 'pinjam' || $old_status === 'terlambat') && ($new_status === 'kembali' || $new_status === 'ditolak')) {
                mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id = $old_book_id");
            }
            // Decrease new stock if newly borrowed
            if (($old_status === 'kembali' || $old_status === 'ditolak' || $old_status === 'pending') && ($new_status === 'pinjam' || $new_status === 'terlambat')) {
                mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = $book_id");
            }

            // Create fine if returned late
            if ($new_status === 'kembali' && ($old_status === 'pinjam' || $old_status === 'terlambat')) {
                $today = date('Y-m-d');
                $days_late = (int)((strtotime($today) - strtotime($due_date)) / 86400);
                if ($days_late > 0) {
                    $amount = $days_late * 1000;
                    mysqli_query($conn, "INSERT IGNORE INTO fines (loan_id, member_id, days_late, amount, status)
                        VALUES ($id, $member_id, $days_late, $amount, 'belum_bayar')");
                }
            }
        }
        return $res;
    } else {
        // Create new loan (Manual Admin)
        $query = "INSERT INTO loans (member_id, book_id, loan_date, due_date, status) 
                  VALUES ($member_id, $book_id, '$loan_date', '$due_date', '$new_status')";
        $res = mysqli_query($conn, $query);
        
        // If status is 'pinjam' or 'terlambat', decrease stock
        if ($res && ($new_status === 'pinjam' || $new_status === 'terlambat')) {
            mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE id = $book_id");
        }
        return $res;
    }
}

function deleteLoan($id) {
    global $conn;
    $id = (int)$id;
    
    // Get info before delete to possibly revert stock
    $res = mysqli_query($conn, "SELECT book_id, status FROM loans WHERE id = $id");
    if ($loan = mysqli_fetch_assoc($res)) {
        if ($loan['status'] === 'pinjam' || $loan['status'] === 'terlambat') {
            mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE id = {$loan['book_id']}");
        }
        return mysqli_query($conn, "DELETE FROM loans WHERE id = $id");
    }
    return false;
}
?>
