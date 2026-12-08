import sys
from rembg import remove, new_session

if len(sys.argv) != 3:
    print("Usage: remove_bg.py input_image output_image")
    sys.exit(1)

input_path = sys.argv[1]
output_path = sys.argv[2]

try:
    session = new_session("u2net")

    with open(input_path, "rb") as f:
        input_data = f.read()

    output_data = remove(
        input_data,
        session=session,
        alpha_matting=False
    )

    with open(output_path, "wb") as f:
        f.write(output_data)

    print("SUCCESS")

except Exception as e:
    print(f"ERROR: {e}")
    sys.exit(1)

