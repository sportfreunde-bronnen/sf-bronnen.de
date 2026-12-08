<?php

require_once __DIR__ . '/src/ContactRecipients.php';

// The recipients of the contact form are maintained in the Panel (page 'Kontakt', field 'Ansprechpartner'),
// see ContactRecipients. The plugin has no options.
Kirby::plugin('sfb/contact', []);
