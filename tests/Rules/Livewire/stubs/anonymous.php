<?php declare(strict_types=1);

namespace App\Livewire\Stubs;

use Livewire\Component;

function anonymousComponent(): Component
{
    return new class extends Component {
        public int $videoId = 0;
    };
}
