"""
Flask API — wachtwoord generator microservice
Aanroepbaar via: GET http://generator:5000/genereer
"""

from flask import Flask, jsonify, request
from password_generator import generate_password, check_strength

app = Flask(__name__)


@app.route('/genereer', methods=['GET'])
def genereer():
    """
    Genereer een wachtwoord.

    Query parameters:
      - length   (int, standaard 16)
      - symbols  (bool: 'true'/'false', standaard true)
      - count    (int, max 20, standaard 1)

    Voorbeeld: GET /genereer?length=20&symbols=false&count=3
    """
    try:
        length  = int(request.args.get('length', 16))
        symbols = request.args.get('symbols', 'true').lower() != 'false'
        count   = min(int(request.args.get('count', 1)), 20)

        if length < 4 or length > 128:
            return jsonify({'fout': 'Lengte moet tussen 4 en 128 zijn'}), 400

        wachtwoorden = [
            {
                'wachtwoord': generate_password(length, symbols),
                'sterkte':    None  # wordt hieronder ingevuld
            }
            for _ in range(count)
        ]

        for item in wachtwoorden:
            item['sterkte'] = check_strength(item['wachtwoord'])

        if count == 1:
            return jsonify(wachtwoorden[0])

        return jsonify({'wachtwoorden': wachtwoorden})

    except (ValueError, TypeError) as e:
        return jsonify({'fout': str(e)}), 400


@app.route('/gezondheid', methods=['GET'])
def gezondheid():
    """Eenvoudige health check voor Docker."""
    return jsonify({'status': 'ok', 'service': 'wachtwoord-generator'})


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=False)