<?php
return ['host'=>getenv('SMTP_HOST')?:'','port'=>(int)(getenv('SMTP_PORT')?:587),'username'=>getenv('SMTP_USERNAME')?:'','password'=>getenv('SMTP_PASSWORD')?:'','from'=>getenv('SMTP_FROM')?:'no-reply@localhost','from_name'=>getenv('SMTP_FROM_NAME')?:'Capstone Defense','secure'=>getenv('SMTP_SECURE')?:'tls'];
