<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::all();

        // 4 returned
        foreach ($books->slice(0, 4) as $book) {
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(20),
                'due_date' => now()->subDays(6),
                'returned_at' => now()->subDays(8),
            ]);
        }

        // 3 borrowed (not yet due)
        foreach ($books->slice(4, 3) as $book) {
            Borrowing::factory()->create(['book_id' => $book->id]);
            $book->decrement('copies_available');
        }

        // 3 overdue
        foreach ($books->slice(7, 3) as $book) {
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(25),
                'due_date' => now()->subDays(10),
            ]);
            $book->decrement('copies_available');
        }
    }
}