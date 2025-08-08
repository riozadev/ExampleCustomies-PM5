<?php

declare(strict_types=1);

namespace Zerka\ExampleCustomies\block;

use customiesdevs\customies\block\permutations\RotatableTrait;

class StateBlock extends \pocketmine\block\Transparent implements \customiesdevs\customies\block\permutations\Permutable{
	use RotatableTrait;
}
