<?php
namespace TYPO3\CMS\Extbase\Configuration {
 interface ConfigurationManagerInterface {const CONFIGURATION_TYPE_FULL_TYPOSCRIPT='full'; public function getConfiguration($type);}
 class Config implements ConfigurationManagerInterface {public array $settings=['apiKey'=>'secret','siteKey'=>'site']; public function getConfiguration($type){return ['plugin.'=>['gtn_friendlycaptcha.'=>['settings'=>$this->settings]]];}}
}
namespace TYPO3\CMS\Core\TypoScript {class TypoScriptService {function convertTypoScriptArrayToPlainArray($a){return $a;}}}
namespace GuzzleHttp\Exception {interface GuzzleException {} class ConnectException extends \Exception implements GuzzleException {}}
namespace TYPO3\CMS\Core\Http {
 class RequestFactory {public int $calls=0; public int $status=200; public string $body='{"success":true}'; public bool $fail=false; function request($url,$method,$options){$this->calls++; if($this->fail)throw new \GuzzleHttp\Exception\ConnectException(); if($options['json']['secret']!=='secret'||$method!=='POST')throw new \Exception('Bad API request'); return new Response($this->status,$this->body);}}
 class Response {function __construct(private $status,private $body){} function getStatusCode(){return $this->status;} function getBody(){return $this->body;}}
}
namespace TYPO3\CMS\Extbase\Mvc {interface RequestInterface {public function getControllerActionName(); public function hasArgument($key); public function getArgument($key);}}
namespace In2code\Powermail\Utility {class HashUtility {static function isHashValid($hash,$mail){return $hash==='valid-hash';}}}
namespace In2code\Powermail\Events {class CustomValidatorEvent {function __construct(private $mail,private $validator){} function getMail(){return $this->mail;} function getCustomValidator(){return $this->validator;}}}
namespace {
 require dirname(__DIR__) . '/Classes/EventListeners/GtnFriendlyCaptchaValidator.php';
 set_error_handler(function($severity,$message,$file,$line){throw new \ErrorException($message,0,$severity,$file,$line);});
 class Field {function __construct(private $type){} function getType(){return $this->type;} function getUid(){return 10;}}
 class Page {function __construct(private $field){} function getFields(){return [$this->field];}}
 class Form {function __construct(private $field){} function getPages(){return [new Page($this->field)];}}
 class Answer {function __construct(private $field,private $value){} function getField(){return $this->field;} function getValue(){return $this->value;}}
 class Mail {function __construct(private $field,private $answers,private $uid){} function getForm(){return new Form($this->field);} function getAnswers(){return $this->answers;} function getUid(){return $this->uid;}}
 class Request implements \TYPO3\CMS\Extbase\Mvc\RequestInterface {function __construct(private $action,private $hash){} function getControllerActionName(){return $this->action;} function hasArgument($key){return $this->hash!==null;} function getArgument($key){return $this->hash;}}
 class Validator {public array $errors=[]; function __construct(private $request){} function getRequest(){return $this->request;} function setErrorAndMessage($field,$message){$this->errors[]=$message;} function isConfirmationActivated(){throw new \Exception('Old FlexForm bug');}}
 $cases=[
 'No captcha/no config'=>[['type'=>'input','noConfig'=>true],0,0],
 'Valid solution'=>[[],0,1],
 'Invalid solution'=>[['body'=>'{"success":false}'],1,1],
 'Omitted answer'=>[['omit'=>true],1,0],
 'Empty solution'=>[['value'=>''],1,0],
 'Array solution'=>[['value'=>['x']],1,0],
 'No-JS placeholder'=>[['value'=>'wrongstring'],1,0],
 'Confirmation preserves token'=>[['action'=>'confirmation'],0,0],
 'Confirmation missing token'=>[['action'=>'confirmation','omit'=>true],1,0],
 'Missing config'=>[['noConfig'=>true],1,0],
 'HTTP 500'=>[['status'=>500],1,1],
 'Malformed JSON'=>[['body'=>'not json'],1,1],
 'Nonboolean success'=>[['body'=>'{"success":"true"}'],1,1],
 'Network error'=>[['fail'=>true],1,1],
 'Missing request'=>[['noRequest'=>true],1,0],
 'Valid persisted opt-in'=>[['uid'=>20,'hash'=>'valid-hash'],0,0],
 'Invalid opt-in hash'=>[['uid'=>20,'hash'=>'wrong','value'=>''],1,0],
 'Unsaved mail hash'=>[['hash'=>'valid-hash','value'=>''],1,0],
 'Unknown action'=>[['action'=>'checkConfirmation'],1,0],
 ];
 foreach($cases as $name=>[$o,$errors,$calls]){
  $field=new Field($o['type']??'gtnFriendlyCaptcha');
  $mail=new Mail($field,($o['omit']??false)?[]:[new Answer($field,$o['value']??'token')],$o['uid']??null);
  $validator=new Validator(($o['noRequest']??false)?null:new Request($o['action']??'create',$o['hash']??null));
  $config=new \TYPO3\CMS\Extbase\Configuration\Config(); if($o['noConfig']??false)$config->settings=[];
  $http=new \TYPO3\CMS\Core\Http\RequestFactory(); $http->status=$o['status']??200; $http->body=$o['body']??'{"success":true}'; $http->fail=$o['fail']??false;
  $listener=new \Gtn\GtnFriendlyCaptcha\EventListeners\GtnFriendlyCaptchaValidator($config,new \TYPO3\CMS\Core\TypoScript\TypoScriptService(),$http);
  $listener(new \In2code\Powermail\Events\CustomValidatorEvent($mail,$validator));
  if(count($validator->errors)!==$errors||$http->calls!==$calls)throw new \Exception('FAIL '.$name);
  echo 'PASS '.$name."\n";
 }
 echo count($cases)." regression tests passed (mocked TYPO3/Powermail/HTTP).\n";
}
