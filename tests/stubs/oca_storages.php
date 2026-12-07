<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\GroupFolders\Mount {
	abstract class GroupFolderStorage implements \OCP\Files\Storage\IStorage {
	}
}

namespace OCA\Files_Sharing {
	abstract class SharedStorage implements \OCP\Files\Storage\ISharedStorage {
	}
}
