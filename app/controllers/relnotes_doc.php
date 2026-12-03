<?php

declare(strict_types=1);

// Link to the current Release Notes draft doc. Update that link every cycle.
$doc = 'https://docs.google.com/document/d/1GqJMeXYjuf6DB7xj9L9tvdIGkSMiCGMgfU-Ce_UmahI/edit?usp=sharing';

header("Location: $doc", true, 302);
exit;
