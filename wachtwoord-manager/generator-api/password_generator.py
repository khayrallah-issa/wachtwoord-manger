"""
Password Generator — zelfde logica als het CLI script uit project 5,
nu als herbruikbare module voor de Flask API.
"""

import random
import string


def generate_password(length: int = 16, use_symbols: bool = True) -> str:
    characters = string.ascii_letters + string.digits
    if use_symbols:
        characters += string.punctuation

    # Zorg dat het wachtwoord altijd minimaal 1 van elk type heeft
    password = [
        random.choice(string.ascii_uppercase),
        random.choice(string.ascii_lowercase),
        random.choice(string.digits),
    ]
    if use_symbols:
        password.append(random.choice(string.punctuation))

    remaining = length - len(password)
    password += random.choices(characters, k=remaining)

    random.shuffle(password)
    return "".join(password)


def check_strength(password: str) -> str:
    has_upper  = any(c.isupper() for c in password)
    has_lower  = any(c.islower() for c in password)
    has_digit  = any(c.isdigit() for c in password)
    has_symbol = any(c in string.punctuation for c in password)
    score = sum([has_upper, has_lower, has_digit, has_symbol])

    if len(password) >= 16 and score == 4:
        return "Sterk"
    elif len(password) >= 12 and score >= 3:
        return "Gemiddeld"
    else:
        return "Zwak"