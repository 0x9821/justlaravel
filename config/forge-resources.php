<?php

return json_decode(file_get_contents(storage_path('app/forge-resources.json')), true, 512, JSON_THROW_ON_ERROR);
