<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin WellBooks',
            'email' => 'admin@wellbooks.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Users
        $users = [];
        $userNames = [
            ['name' => 'Rakan Ahmad', 'email' => 'rakan@gmail.com'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@gmail.com'],
            ['name' => 'Budi Santoso', 'email' => 'budi@gmail.com'],
            ['name' => 'Aisyah Putri', 'email' => 'aisyah@gmail.com'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@gmail.com'],
        ];

        foreach ($userNames as $u) {
            $users[] = User::create([
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }

        // Create Categories
        $categories = [];
        $categoryData = [
            ['name' => 'Fiksi', 'description' => 'Novel, cerpen, dan karya fiksi lainnya'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku pengetahuan, biografi, dan sejarah'],
            ['name' => 'Sains & Teknologi', 'description' => 'Buku ilmiah dan teknologi terkini'],
            ['name' => 'Anak-Anak', 'description' => 'Buku cerita dan edukasi untuk anak'],
            ['name' => 'Komik & Manga', 'description' => 'Komik lokal dan manga Jepang'],
            ['name' => 'Self Improvement', 'description' => 'Buku pengembangan diri dan motivasi'],
        ];

        foreach ($categoryData as $c) {
            $categories[] = Category::create($c);
        }

        // Create Books
        $booksData = [
            ['category' => 0, 'title' => 'Mystery of The Dark Village', 'author' => 'John Steinback', 'price' => 131610, 'old_price' => null, 'stock' => 25],
            ['category' => 0, 'title' => 'Our Family Mysteries Ever', 'author' => 'James Patterson', 'price' => 59000, 'old_price' => 89000, 'stock' => 18],
            ['category' => 0, 'title' => 'Secrets of the Nobel Quilt', 'author' => 'Ernest Hemingway', 'price' => 71650, 'old_price' => null, 'stock' => 30],
            ['category' => 0, 'title' => 'Kaleidoscope Chronicles Book', 'author' => 'Michael Crichton', 'price' => 130750, 'old_price' => 199000, 'stock' => 12],
            ['category' => 1, 'title' => 'Sejarah Peradaban Dunia', 'author' => 'Ahmad Mansur', 'price' => 85000, 'old_price' => null, 'stock' => 50],
            ['category' => 1, 'title' => 'Biografi Pahlawan Nusantara', 'author' => 'Soekarno', 'price' => 95000, 'old_price' => 120000, 'stock' => 35],
            ['category' => 2, 'title' => 'Artificial Intelligence Dasar', 'author' => 'Dr. Tech', 'price' => 150000, 'old_price' => null, 'stock' => 20],
            ['category' => 2, 'title' => 'Web Development Modern', 'author' => 'Laravel Master', 'price' => 125000, 'old_price' => 175000, 'stock' => 40],
            ['category' => 3, 'title' => 'Petualangan Si Kancil', 'author' => 'Ibu Guru', 'price' => 35000, 'old_price' => null, 'stock' => 100],
            ['category' => 3, 'title' => 'Belajar ABC Menyenangkan', 'author' => 'Tim Edukasi', 'price' => 28000, 'old_price' => 40000, 'stock' => 80],
            ['category' => 4, 'title' => 'One Piece Vol. 108', 'author' => 'Eiichiro Oda', 'price' => 45000, 'old_price' => null, 'stock' => 60],
            ['category' => 4, 'title' => 'Naruto Complete Collection', 'author' => 'Masashi Kishimoto', 'price' => 550000, 'old_price' => 750000, 'stock' => 15],
            ['category' => 5, 'title' => 'First Love Shadows of Nebula', 'author' => 'John Grisham', 'price' => 92600, 'old_price' => null, 'stock' => 22],
            ['category' => 5, 'title' => 'Love in Bloom Timeless Wisdom', 'author' => 'Octavia E. Butler', 'price' => 92600, 'old_price' => null, 'stock' => 28],
            ['category' => 5, 'title' => 'Atomic Habits', 'author' => 'James Clear', 'price' => 98000, 'old_price' => 120000, 'stock' => 45],
        ];

        $books = [];
        foreach ($booksData as $b) {
            $books[] = Book::create([
                'category_id' => $categories[$b['category']]->id,
                'title' => $b['title'],
                'author' => $b['author'],
                'price' => $b['price'],
                'old_price' => $b['old_price'],
                'stock' => $b['stock'],
                'description' => 'Buku ' . $b['title'] . ' oleh ' . $b['author'] . '. Tersedia di WellBooks Library.',
                'is_active' => true,
            ]);
        }

        // Create Orders
        $statuses = ['pending', 'processing', 'completed', 'cancelled'];

        foreach ($users as $uIndex => $user) {
            $orderCount = rand(1, 3);
            for ($o = 0; $o < $orderCount; $o++) {
                $itemCount = rand(1, 4);
                $selectedBooks = collect($books)->random($itemCount);
                $totalAmount = 0;

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber() . $uIndex . $o,
                    'user_id' => $user->id,
                    'total_amount' => 0,
                    'status' => $statuses[array_rand($statuses)],
                    'shipping_address' => 'Jl. Contoh No. ' . rand(1, 100) . ', Jakarta',
                    'notes' => $o === 0 ? 'Tolong packing yang rapi ya' : null,
                ]);

                foreach ($selectedBooks as $book) {
                    $qty = rand(1, 3);
                    $subtotal = $book->price * $qty;
                    $totalAmount += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $book->id,
                        'quantity' => $qty,
                        'price' => $book->price,
                        'subtotal' => $subtotal,
                    ]);
                }

                $order->update(['total_amount' => $totalAmount]);
            }
        }
    }
}
