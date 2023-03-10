<?php

namespace HiroTeam\HiroCore\blocks;

use customiesdevs\customies\block\Material;
use customiesdevs\customies\block\Model;
use customiesdevs\customies\item\CreativeInventoryInfo;
use pocketmine\math\Vector3;

class CustomBlock
{
    public function __construct(
        private  string                $identifier,
        private                                $getBlock,
        private  array                 $materials = [],
        private  string                $geometry = 'geometry.block',
        private  array                 $modelVectors = [],
        private bool                    $collision = true,
        private  ?CreativeInventoryInfo $creativeInfo =  null,
        private bool $logRegister = true,
    )
    {
        if (empty($this->modelVectors)){
            $this->modelVectors = [new Vector3(-8, 0, -8), new Vector3(16, 16, 16)];
        }
        if ($this->creativeInfo === null){
            $this->creativeInfo = new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS, CreativeInventoryInfo::CATEGORY_NATURE);
        }
    }

    /**
     * @return string
     */
    public function getIdentifier(): string
    {
        return 'hiroshima:' . $this->identifier;
    }

    /**
     * @return callable
     */
    public function getGetBlock()
    {
        return $this->getBlock;
    }

    /**
     * @return Material[]
     */
    public function getMaterials(): array
    {
        if (empty($this->materials)){
            return [new Material(Material::TARGET_ALL, $this->identifier, Material::RENDER_METHOD_ALPHA_TEST)];
        }
        return $this->materials;
    }

    /**
     * @return string
     */
    public function getGeometry(): string
    {
        return $this->geometry;
    }

    /**
     * @return ?CreativeInventoryInfo
     */
    public function getCreativeInfo(): ?CreativeInventoryInfo
    {
        if ($this->creativeInfo){
            return $this->creativeInfo;
        }
        return null;
    }

    /**
     * @return array
     */
    public function getModelVectors(): array
    {
        return $this->modelVectors;
    }

    /**
     * @return bool
     */
    public function isCollision(): bool
    {
        return $this->collision;
    }

    /**
     * @return bool
     */
    public function isLogRegister(): bool
    {
        return $this->logRegister;
    }
}