"""Run against a local PHP server: python -m unittest discover -s tests."""
import os
import unittest
from urllib.parse import urlencode
from urllib.request import urlopen

BASE = os.environ.get("WDL_BASE_URL", "http://127.0.0.1:8000")

class MarksTest(unittest.TestCase):
    def submit(self, marks):
        fields = [("name", "Example & Student")] + [("marks[]", m) for m in marks]
        with urlopen(BASE + "/17.Students_Marks.php", urlencode(fields).encode(), timeout=5) as response:
            return response.read().decode()
    def test_valid(self):
        page = self.submit([0, 25, 50, 75, 100])
        self.assertIn("250 / 500", page)
        self.assertIn("50.00", page)
        self.assertIn("Example &amp; Student", page)
    def test_invalid(self):
        for marks in ([], [1]*4, [1]*6, [101]*5, ["x"]*5):
            with self.subTest(marks=marks):
                self.assertIn('role="alert"', self.submit(marks))
