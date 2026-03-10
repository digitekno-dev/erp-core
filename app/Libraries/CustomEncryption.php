<?php namespace App\Libraries;

class CustomEncryption
{

	var $_hash_type	= 'sha1';
	var $_mcrypt_cipher;
	var $_mcrypt_exists = FALSE;

        /**
	 * Constructor
	 *
	 * Simply determines whether the mcrypt library exists.
	 *
	 */
	public function __construct()
	{
                if (!function_exists("openssl_decrypt")) {
                        throw new Exception("aesDecrypt needs openssl php module.");
                }
	}

        public function sayHi()
        {
                return "Hello World!";
        }

        /**
	 * /**
	 * Decode
	 *
	 * Reverses the above process
	 *
	 * @access	public
	 * @param	string
	 * @param	string
	 * @return	string
	 */
	function decode($string, $key = '')
	{
		//$key = $this->get_key($key);

		if (preg_match('/[^a-zA-Z0-9\/\+=]/', $string))
		{
			return FALSE;
		}

                $ciphertext = base64_decode($string);

                $key    = getenv('encryption.key');
                $method = 'AES-256-CBC';
                $ivSize = openssl_cipher_iv_length($method);
                $iv     = substr($ciphertext,0,$ivSize);
                $data   = substr($ciphertext,$ivSize);
                $clear  = openssl_decrypt ($data, $method, $key, OPENSSL_RAW_DATA|OPENSSL_ZERO_PADDING, $iv);

                return $clear;
                
	}

        /**
	 * Adds permuted noise to the IV + encrypted data to protect
	 * against Man-in-the-middle attacks on CBC mode ciphers
	 * http://www.ciphersbyritter.com/GLOSSARY.HTM#IV
	 *
	 * Function description
	 *
	 * @access	private
	 * @param	string
	 * @param	string
	 * @return	string
	 */
	function _add_cipher_noise($data, $key)
	{
		$keyhash = $this->hash($key);
		$keylen = strlen($keyhash);
		$str = '';

		for ($i = 0, $j = 0, $len = strlen($data); $i < $len; ++$i, ++$j)
		{
			if ($j >= $keylen)
			{
				$j = 0;
			}

			$str .= chr((ord($data[$i]) + ord($keyhash[$j])) % 256);
		}

		return $str;
	}
} 