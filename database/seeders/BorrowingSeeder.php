<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::orderBy('id')->get();

        // [book index, borrower name, ID number, status]
        $records = [
            [0, 'Kathryn Bernardo', '251-00001', 'returned'],
            [1, 'Daniel Padilla', '251-00002', 'returned'],
            [2, 'Liza Soberano', '251-00003', 'returned'],
            [3, 'Enrique Gil', '251-00004', 'returned'],
            [8, 'Regie Burdeos', '251-01981', 'borrowed'],
            [9, 'Hazel', '251-00006', 'borrowed'],
            [5, 'Nadine Lustre', '251-00007', 'borrowed'],
            [10, 'James Reid', '251-00008', 'overdue'],
            [6, 'Sarah Geronimo', '251-00009', 'overdue'],
            [12, 'Piolo Pascual', '251-00010', 'overdue'],
        ];

        foreach ($records as [$index, $name, $idNumber, $status]) {
            $book = $books[$index];

            if ($status === 'returned') {
                $borrowedAt = now()->subDays(20);
                $dueDate = now()->subDays(6);
                $returnedAt = now()->subDays(8);
            } elseif ($status === 'borrowed') {
                $borrowedAt = now()->subDays(3);
                $dueDate = now()->addDays(10);
                $returnedAt = null;
            } else {
                $borrowedAt = now()->subDays(25);
                $dueDate = now()->subDays(10);
                $returnedAt = null;
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $name,
                'borrower_id_number' => $idNumber,
                'borrowed_at' => $borrowedAt->toDateString(),
                'due_date' => $dueDate->toDateString(),
                'returned_at' => $returnedAt?->toDateString(),
            ]);

            // Unreturned borrowings reduce available copies
            if ($returnedAt === null) {
                $book->decrement('copies_available');
            }
        }
    }
}