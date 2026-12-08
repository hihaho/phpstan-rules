<?php declare(strict_types=1);

namespace Vendor\Package\Traits;

use App\Livewire\Stubs\Traits\SelectsVideos;
use Livewire\Component;

trait SelectsFolders
{
    public int $folderId = 0;
}

final class UsesTraitFromApp extends Component
{
    use SelectsVideos;
}
