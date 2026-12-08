<?php declare(strict_types=1);

namespace App\Livewire\Stubs\Traits;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Vendor\Package\Traits\SelectsFolders;

trait SelectsVideos
{
    public int $videoId = 0;

    #[Locked]
    public int $lockedId = 0;

    public bool $hasId = false;

    protected int $protectedId = 0;

    /** @phpstan-ignore hihaho.livewire.unlockedIdProperty (the server scopes this id to the folder) */
    public int $pickedId = 0;
}

final class FirstComponent extends Component
{
    use SelectsVideos;
}

final class SecondComponent extends Component
{
    use SelectsVideos;
}

final class NotAComponent
{
    use SelectsVideos;
}

final class UsesTraitFromOutside extends Component
{
    use SelectsFolders;
}

final class LocksTheTraitId extends Component
{
    use SelectsVideos;

    #[Locked]
    public int $videoId = 0;
}

final class RedeclaresTheTraitId extends Component
{
    use SelectsVideos;

    public int $videoId = 0;
}

trait PromotesAnId
{
    public function __construct(
        public int $promotedVideoId = 0,
    ) {}
}

final class UsesPromotingTrait extends Component
{
    use PromotesAnId;
}

