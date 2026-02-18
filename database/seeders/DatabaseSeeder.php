<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LibraryItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin User',
            'username' => 'admin',
            'email'    => 'admin@library.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Sample library items
        $items = [
            ['The Great Gatsby',          'F. Scott Fitzgerald', 'book',    'Fiction',     1925, 180, 5],
            ['To Kill a Mockingbird',      'Harper Lee',          'book',    'Fiction',     1960, 281, 3],
            ['1984',                       'George Orwell',       'book',    'Dystopian',   1949, 328, 4],
            ['A Brief History of Time',    'Stephen Hawking',     'book',    'Science',     1988, 212, 2],
            ['The Alchemist',              'Paulo Coelho',        'book',    'Fiction',     1988, 208, 6],
            ['Sapiens',                    'Yuval Noah Harari',   'book',    'History',     2011, 443, 3],
            ['Thinking, Fast and Slow',    'Daniel Kahneman',     'book',    'Psychology',  2011, 499, 2],
            ['Clean Code',                 'Robert C. Martin',    'book',    'Technology',  2008, 464, 4],
            ['Machine Learning Basics',    'Andrew Ng',           'paper',   'Technology',  2022, 30,  1],
            ['Nature Climate Change Vol.', 'Various Authors',     'journal', 'Science',     2023, 50,  1],
            ['The Road',                   'Cormac McCarthy',     'book',    'Fiction',     2006, 287, 2],
            ['Atomic Habits',              'James Clear',         'book',    'Self-Help',   2018, 320, 5],
        ];

        foreach ($items as [$title, $author, $type, $genre, $year, $pages, $copies]) {
            LibraryItem::create([
                'title'            => $title,
                'author'           => $author,
                'type'             => $type,
                'genre'            => $genre,
                'published_year'   => $year,
                'pages'            => $pages,
                'total_copies'     => $copies,
                'available_copies' => $copies,
                'status'           => 'active',
            ]);
        }
    }
}
