<?php

namespace luyatests\core\web;

use luya\web\Request;
use luyatests\data\modules\unitmodule\Module;
use Yii;

class RequestTest extends \luyatests\LuyaWebTestCase
{
    public function testCustomCookieValidationKey()
    {
        $request = new Request();
        $this->assertFalse($request->hasCustomCookieValidationKey());
        foreach ([0, 123, false, true, null, '', ['example']] as $key) {
            $request->cookieValidationKey = $key;
            $this->assertFalse($request->hasCustomCookieValidationKey());
        }

        $request->cookieValidationKey = 'example';
        $this->assertTrue($request->hasCustomCookieValidationKey());
        $request->enableCookieValidation = false;
        $this->assertFalse($request->hasCustomCookieValidationKey());
    }

    public function testisAdmin()
    {
        $this->app->setModule('newsadmin', ['class' => Module::class]);
        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'admin/test/';
        $this->assertEquals(true, $request->getIsAdmin(true));

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'admin/';
        $this->assertEquals(true, $request->getIsAdmin(true));

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'admin';
        $this->assertEquals(true, $request->getIsAdmin(true));

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'nothing/inside/test/';
        $this->assertEquals(false, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'administrator';
        $this->assertEquals(false, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'nothing/admin/test/';
        $this->assertEquals(false, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'newsadmin/foo/test/';
        $this->assertEquals(true, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'test/admin/test/';
        $this->assertEquals(false, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'admin/ÜÄß';
        $this->assertEquals(true, $request->isAdmin);

        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = 'de/admin/test/';
        $this->assertEquals(true, $request->isAdmin);

        // changing language code in composition pattern
        Yii::$app->composition->pattern = '<langShortCode:[0-9]{1}>';
        $request = new Request();
        $request->forceWebRequest = true;
        $request->pathInfo = '1/admin/test/';
        $this->assertEquals(true, $request->isAdmin);
    }
}
