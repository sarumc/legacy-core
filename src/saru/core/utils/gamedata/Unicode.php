<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\utils\gamedata;

enum Unicode: string
{
    #XBOX
    case XBOX_A_BUTTON = "\u{E000}";
    case XBOX_B_BUTTON = "\u{E001}";
    case XBOX_X_BUTTON = "\u{E002}";
    case XBOX_Z_BUTTON = "\u{E003}";
    case XBOX_LB_BUTTON = "\u{E004}";
    case XBOX_RB_BUTTON = "\u{E005}";
    case XBOX_LT_BUTTON = "\u{E006}";
    case XBOX_RT_BUTTON = "\u{E007}";
    case XBOX_SELECT_BUTTON = "\u{E008}";
    case XBOX_START_BUTTON = "\u{E009}";
    case XBOX_LEFT_STICK_BUTTON = "\u{E00A}";
    case XBOX_RIGHT_STICK_BUTTON = "\u{E00B}";
    case XBOX_D_PAD_UP = "\u{E00C}";
    case XBOX_D_PAD_LEFT = "\u{E00D}";
    case XBOX_D_PAD_DOWN = "\u{E00E}";
    case XBOX_D_PAD_RIGHT = "\u{E00F}";

    #PLAYSTATION
    case PS_CROSS_BUTTON = "\u{E020}";
    case PS_CIRCLE_BUTTON = "\u{E021}";
    case PS_SQUARE_BUTTON = "\u{E022}";
    case PS_TRIANGLE_BUTTON = "\u{E023}";
    case PS_L1_BUTTON = "\u{E024}";
    case PS_R1_BUTTON = "\u{E025}";
    case PS_L2_BUTTON = "\u{E026}";
    case PS_R2_BUTTON = "\u{E027}";
    case PS_SELECT_BUTTON = "\u{E028}";
    case PS_START_BUTTON = "\u{E029}";
    case PS_LEFT_STICK_BUTTON = "\u{E02A}";
    case PS_RIGHT_STICK_BUTTON = "\u{E02B}";
    case PS_RIGHT_D_PAD_UP = "\u{E02C}";
    case PS_RIGHT_D_PAD_LEFT = "\u{E02D}";
    case PS_RIGHT_D_PAD_DOWN = "\u{E02E}";
    case PS_RIGHT_D_PAD_RIGHT = "\u{E02F}";

    #NINTENDO
    case NINTENDO_A_BUTTON = "\u{E040}";
    case NINTENDO_B_BUTTON = "\u{E041}";
    case NINTENDO_X_BUTTON = "\u{E042}";
    case NINTENDO_Y_BUTTON = "\u{E043}";
    case NINTENDO_L_BUTTON = "\u{E044}";
    case NINTENDO_R_BUTTON = "\u{E045}";
    case NINTENDO_ZL_BUTTON = "\u{E046}";
    case NINTENDO_ZR_BUTTON = "\u{E047}";
    case NINTENDO_MINUS_BUTTON = "\u{E048}";
    case NINTENDO_PLUS_BUTTON = "\u{E049}";
    case NINTENDO_LEFT_STICK_BUTTON = "\u{E04A}";
    case NINTENDO_RIGHT_STICK_BUTTON = "\u{E04B}";
    case NINTENDO_D_PAD_UP = "\u{E04C}";
    case NINTENDO_D_PAD_LEFT = "\u{E04D}";
    case NINTENDO_D_PAD_DOWN = "\u{E04E}";
    case NINTENDO_D_PAD_RIGHT = "\u{E04F}";

    #WINDOWS
    case WINDOWS_LEFT_MOUSE = "\u{E060}";
    case WINDOWS_RIGHT_MOUSE = "\u{E061}";
    case WINDOWS_MIDDLE_MOUSE = "\u{E062}";

    #MOBILE
    case MOBILE_FORWARD_ARROW_UP = "\u{E080}";
    case MOBILE_FORWARD_ARROW_LEFT = "\u{E081}";
    case MOBILE_FORWARD_ARROW_DOWN = "\u{E082}";
    case MOBILE_FORWARD_ARROW_RIGHT = "\u{E083}";
    case MOBILE_JUMP_BUTTON = "\u{E084}";
    case MOBILE_SNEAK_BUTTON = "\u{E085}";
    case MOBILE_FLY_UP_BUTTON = "\u{E086}";
    case MOBILE_FLY_DOWN_BUTTON = "\u{E087}";

    #MR

    #RIFT

    #ALL
    case CRAFTABLE_TOGGLE_ON = "\u{E0A0}";
    case CRAFTABLE_TOGGLE_OFF = "\u{E0A1}";
    case FOOD = "\u{E100}";
    case ARMOR = "\u{E101}";
    case COINS = "\u{E102}";
    case GOLEM = "\u{E103}";
}
