<?php

namespace Config;

use Myth\Auth\Config\Auth as AuthConfig;

class Auth extends AuthConfig
{
	/**
	 * Nonaktifkan aktivasi email saat registrasi.
	 */
	public $requireActivation = null;

	/**
	 * Nonaktifkan validator bawaan Myth:Auth yang bentrok dengan CodeIgniter 4.7
	 */
	public $passwordValidators = [];
}
