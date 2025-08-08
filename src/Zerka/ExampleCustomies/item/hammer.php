<?php

declare(strict_types=1);

namespace Zerka\ExampleCustomies\item;

use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\ItemComponentsTrait;
use pocketmine\item\ItemIdentifier;

class hammer extends \pocketmine\item\Item implements \customiesdevs\customies\item\ItemComponents{

	use ItemComponentsTrait;

	public function __construct(ItemIdentifier $identifier){
		$name = 'hammer';

		parent::__construct($identifier, $name);
		$this->initComponent($name, new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS));
	}

	public function isFireProof() : bool { return true; }
}