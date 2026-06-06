<?php

namespace App\Livewire;

use App\Models\Review;
use Livewire\Component;

class ReviewSubmissionForm extends Component
{
    public string $name = '';

    public int $rating = 5;

    public string $message = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Review::query()->create([
            'patient_name' => $data['name'],
            'content' => $data['message'],
            'rating' => $data['rating'],
            'status' => 'pending',
            'approved_at' => null,
        ]);

        $this->submitted = true;
        $this->reset(['name', 'rating', 'message']);
        $this->rating = 5;
    }

    public function render()
    {
        return view('livewire.review-submission-form');
    }
}
