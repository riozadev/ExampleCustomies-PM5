<?php

declare(strict_types=1);

namespace Zerka\ExampleCustomies;

use pocketmine\block\{BlockBreakInfo, BlockIdentifier, BlockTypeIds, BlockTypeInfo};
use pocketmine\resourcepacks\ZippedResourcePack;
use pocketmine\math\Vector3;

use Symfony\Component\Filesystem\Path;

use customiesdevs\customies\block\{CustomiesBlockFactory, Material, Model};
use customiesdevs\customies\item\CustomiesItemFactory;
use customiesdevs\customies\item\CreativeInventoryInfo;

use Zerka\ExampleCustomies\item\hammer;
use Zerka\ExampleCustomies\block\StateBlock;
use Zerka\ExampleCustomies\types\IdsCustom;

use function array_merge;

class Factory {

    /** @var Loader */
    public Loader $loader;

    /** @var string */
    public const NAME_RP = 'ExampleCustomies.zip';

    /**
     * @param \Zerka\ExampleCustomies\Loader $loader
     */
    public function __construct(Loader $loader){
        $this->loader = $loader;

        $this->setupRp();
        $this->registerCustomItem();
        $this->registerCustomBlock();

    }

    /**
     * @return void
     */
    protected function setupRP() : void {
		$this->loader->saveResource(self::NAME_RP);
		$rpManager = $this->loader->getServer()->getResourcePackManager();
		$rpManager->setResourceStack(array_merge($rpManager->getResourceStack(), [new ZippedResourcePack(Path::join($this->loader->getDataFolder(), self::NAME_RP))]));
		(new \ReflectionProperty($rpManager, "serverForceResources"))->setValue($rpManager, true);

	}

    /**
     * @return void
     */
    protected function registerCustomItem() : void {
        CustomiesItemFactory::getInstance()->registerItem(hammer::class, IdsCustom::Hammer, "Hammer");
    }

    /**
     * @return void
     */
    protected function registerCustomBlock() : void {
        $id = BlockTypeIds::newId();

		CustomiesBlockFactory::getInstance()->registerBlock(
			static fn() => new StateBlock(new BlockIdentifier($id), "laptop", new BlockTypeInfo(new BlockBreakInfo(0.3))),
			IdsCustom::Laptop,
			new Model([new Material(Material::TARGET_ALL, "laptop", Material::RENDER_METHOD_ALPHA_TEST)], "geometry.laptop", new Vector3(-8, 0, -8), new Vector3(16, 16, 16)),
			new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS, CreativeInventoryInfo::NONE),
		);
    }
}