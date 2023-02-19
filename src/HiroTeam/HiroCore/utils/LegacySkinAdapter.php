<?php

namespace HiroTeam\HiroCore\utils;

use Exception;
use JsonException;
use pocketmine\entity\Skin;
use pocketmine\network\mcpe\convert\LegacySkinAdapter as PMLegacySkinAdapter;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;

class LegacySkinAdapter extends PMLegacySkinAdapter {

	/** @var SkinData[] */
	private array $skinsData = [];

	/**
	 * @throws JsonException
	 * @throws Exception
	 */
	public function fromSkinData(SkinData $data): Skin {
		if ($data->isPersona()) {
			$id = $data->getSkinId();
			$this->skinsData[$id] = $data;
			return new Skin($id, str_repeat(random_bytes(3) . "\xff", 2048));
		}
		return parent::fromSkinData($data);
	}

	/**
	 * @throws JsonException
	 */
	public function toSkinData(Skin $skin): SkinData {
		return $this->skinsData[$skin->getSkinId()] ?? parent::toSkinData($skin);
	}
}