<?php

declare(strict_types=1);

namespace hoku\core\utils\interfaces;

interface Unicode {

    #XBOX
    const XBOX_A_BUTTON = "\u{E000}";
    const XBOX_B_BUTTON = "\u{E001}";
    const XBOX_X_BUTTON = "\u{E002}";
    const XBOX_Z_BUTTON = "\u{E003}";
    const XBOX_LB_BUTTON = "\u{E004}";
    const XBOX_RB_BUTTON = "\u{E005}";
    const XBOX_LT_BUTTON = "\u{E006}";
    const XBOX_RT_BUTTON = "\u{E007}";
    const XBOX_SELECT_BUTTON = "\u{E008}";
    const XBOX_START_BUTTON = "\u{E009}";
    const XBOX_LEFT_STICK_BUTTON = "\u{E00A}";
    const XBOX_RIGHT_STICK_BUTTON = "\u{E00B}";
    const XBOX_D_PAD_UP = "\u{E00C}";
    const XBOX_D_PAD_LEFT = "\u{E00D}";
    const XBOX_D_PAD_DOWN = "\u{E00E}";
    const XBOX_D_PAD_RIGHT = "\u{E00F}";

    #PLAYSTATION
    const PS_CROSS_BUTTON = "\u{E020}";
    const PS_CIRCLE_BUTTON = "\u{E021}";
    const PS_SQUARE_BUTTON = "\u{E022}";
    const PS_TRIANGLE_BUTTON = "\u{E023}";
    const PS_L1_BUTTON = "\u{E024}";
    const PS_R1_BUTTON = "\u{E025}";
    const PS_L2_BUTTON = "\u{E026}";
    const PS_R2_BUTTON = "\u{E027}";
    const PS_SELECT_BUTTON = "\u{E028}";
    const PS_START_BUTTON = "\u{E029}";
    const PS_LEFT_STICK_BUTTON = "\u{E02A}";
    const PS_RIGHT_STICK_BUTTON = "\u{E02B}";
    const PS_RIGHT_D_PAD_UP  = "\u{E02C}";
    const PS_RIGHT_D_PAD_LEFT = "\u{E02D}";
    const PS_RIGHT_D_PAD_DOWN  = "\u{E02E}";
    const PS_RIGHT_D_PAD_RIGHT  = "\u{E02F}";

    #NINTENDO
    const NINTENDO_A_BUTTON = "\u{E040}";
    const NINTENDO_B_BUTTON = "\u{E041}";
    const NINTENDO_X_BUTTON = "\u{E042}";
    const NINTENDO_Y_BUTTON = "\u{E043}";
    const NINTENDO_L_BUTTON = "\u{E044}";
    const NINTENDO_R_BUTTON = "\u{E045}";
    const NINTENDO_ZL_BUTTON = "\u{E046}";
    const NINTENDO_ZR_BUTTON = "\u{E047}";
    const NINTENDO_MINUS_BUTTON = "\u{E048}";
    const NINTENDO_PLUS_BUTTON = "\u{E049}";
    const NINTENDO_LEFT_STICK_BUTTON = "\u{E04A}";
    const NINTENDO_RIGHT_STICK_BUTTON = "\u{E04B}";
    const NINTENDO_D_PAD_UP = "\u{E04C}";
    const NINTENDO_D_PAD_LEFT = "\u{E04D}";
    const NINTENDO_D_PAD_DOWN = "\u{E04E}";
    const NINTENDO_D_PAD_RIGHT = "\u{E04F}";

    #WINDOWS
    const WINDOWS_LEFT_MOUSE = "\u{E060}";
    const WINDOWS_RIGHT_MOUSE = "\u{E061}";
    const WINDOWS_MIDDLE_MOUSE = "\u{E062}";

    #MOBILE
    const MOBILE_FORWARD_ARROW_UP = "\u{E080}";
    const MOBILE_FORWARD_ARROW_LEFT = "\u{E081}";
    const MOBILE_FORWARD_ARROW_DOWN = "\u{E082}";
    const MOBILE_FORWARD_ARROW_RIGHT = "\u{E083}";
    const MOBILE_JUMP_BUTTON = "\u{E084}";
    const MOBILE_SNEAK_BUTTON = "\u{E085}";
    const MOBILE_FLY_UP_BUTTON = "\u{E086}";
    const MOBILE_FLY_DOWN_BUTTON = "\u{E087}";

    #MR

    #RIFT

    #ALL
    const CRAFTABLE_TOGGLE_ON = "\u{E0A0}";
    const CRAFTABLE_TOGGLE_OFF = "\u{E0A1}";
    const FOOD = "\u{E100}";
    const ARMOR = "\u{E101}";
    const COINS = "\u{E102}";
    const GOLEM = "\u{E103}";
}