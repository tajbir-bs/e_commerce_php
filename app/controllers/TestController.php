<?php

class TestController extends Controller {

    public function index() {

        $testModel = new Test();
        $tests = $testModel->getCartItems();

        $this->view('test/index', [
            'tests' => $tests
        ]);
    }
}