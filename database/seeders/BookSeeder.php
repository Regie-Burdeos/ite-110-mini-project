<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Noli Me Tangere', 'Jose Rizal', '9780000000001', 'Fiction'],
            ['El Filibusterismo', 'Jose Rizal', '9780000000002', 'Fiction'],
            ['Florante at Laura', 'Francisco Balagtas', '9780000000003', 'Fiction'],
            ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780000000004', 'Fiction'],
            ['The Alchemist', 'Paulo Coelho', '9780000000005', 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', '9780000000006', 'Science'],
            ['Cosmos', 'Carl Sagan', '9780000000007', 'Science'],
            ['The Selfish Gene', 'Richard Dawkins', '9780000000008', 'Science'],
            ['Clean Code', 'Robert C. Martin', '9780000000009', 'IT'],
            ['The Pragmatic Programmer', 'Andrew Hunt', '9780000000010', 'IT'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', '9780000000011', 'IT'],
            ['Database System Concepts', 'Abraham Silberschatz', '9780000000012', 'IT'],
            ['Sapiens', 'Yuval Noah Harari', '9780000000013', 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', '9780000000014', 'History'],
            ['The Philippines: A Past Revisited', 'Renato Constantino', '9780000000015', 'History'],
        ];

        foreach ($books as [$title, $author, $isbn, $category]) {
            Book::create([
                'title' => $title,
                'author' => $author,
                'isbn' => $isbn,
                'category' => $category,
                'copies_available' => 5,
            ]);
        }
    }
}