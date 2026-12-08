<?php

namespace Kraftausdruck\Extensions;

use TractorCow\Robots\Robots;
use SilverStripe\Assets\Folder;
use SilverStripe\Core\Extension;
use SilverStripe\Security\Security;

/**
 * @extends Extension<Robots>
 */
class RobotsFoldersExtension extends Extension
{
    /**
     * @param array<int, string> $urls
     */
    protected function updateDisallowedUrls(&$urls): void
    {
        if (Robots::config()->disallow_unsearchable) {
            $blockingFolders = Folder::get()->filter(['ShowInSearch' => 0]);
            $currentUser = Security::getCurrentUser();
            Security::setCurrentUser(null);
            try {
                foreach ($blockingFolders as $folder) {
                    if ($folder->canView()) {
                        $urls[] = '/assets/' . $folder->getFilename();
                    }
                }
            } finally {
                Security::setCurrentUser($currentUser);
            }
        }
    }
}
